import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:todolist/api_service.dart';
import 'package:todolist/midtrans_payment_screen.dart';
import 'package:todolist/receipt_screen.dart';

// Model untuk item di keranjang
class CartItem {
  final int id;
  final String name;
  final double price;
  int quantity;

  CartItem({
    required this.id,
    required this.name,
    required this.price,
    this.quantity = 1,
  });
}

class CashierScreen extends StatefulWidget {
  const CashierScreen({super.key});
  @override
  State<CashierScreen> createState() => _CashierScreenState();
}

class _CashierScreenState extends State<CashierScreen> {
  late Future<List<dynamic>> _menusFuture;
  final List<CartItem> _cart = [];
  final NumberFormat currencyFormatter = NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);
  bool _isProcessingPayment = false;

  @override
  void initState() {
    super.initState();
    _menusFuture = ApiService.getMenus();
  }

  // --- LOGIKA KERANJANG ---
  void _addToCart(dynamic menu) {
    setState(() {
      for (var item in _cart) {
        if (item.id == menu['id']) {
          item.quantity++;
          return;
        }
      }
      _cart.add(CartItem(
        id: menu['id'],
        name: menu['name'],
        price: double.parse(menu['price'].toString()),
      ));
    });
  }

  void _incrementQuantity(CartItem item) {
    setState(() => item.quantity++);
  }

  void _decrementQuantity(CartItem item) {
    setState(() {
      if (item.quantity > 1) {
        item.quantity--;
      } else {
        _cart.remove(item);
      }
    });
  }

  double get _totalPrice => _cart.fold(0, (sum, item) => sum + (item.price * item.quantity));

  // --- LOGIKA PEMBAYARAN ---

  void _showPaymentMethodDialog() {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        backgroundColor: Colors.green[50],
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
        title: const Text('Pilih Metode Pembayaran', style: TextStyle(color: Color(0xFF1B5E20))),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            ListTile(
              leading: const Icon(Icons.money, color: Color(0xFF388E3C)),
              title: const Text('Tunai (Cash)', style: TextStyle(color: Color(0xFF388E3C))),
              onTap: () {
                Navigator.of(context).pop();
                _showCashPaymentDialog();
              },
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              tileColor: Colors.green[100],
              hoverColor: Colors.green[200],
            ),
            const SizedBox(height: 10),
            ListTile(
              leading: const Icon(Icons.credit_card, color: Color(0xFF388E3C)),
              title: const Text('Kartu / E-Wallet (Midtrans)', style: TextStyle(color: Color(0xFF388E3C))),
              onTap: () {
                Navigator.of(context).pop();
                _processTransaction('midtrans');
              },
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
              tileColor: Colors.green[100],
              hoverColor: Colors.green[200],
            ),
          ],
        ),
      ),
    );
  }

  void _showCashPaymentDialog() {
    final cashController = TextEditingController();
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        backgroundColor: Colors.green[50],
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(18)),
        title: const Text('Pembayaran Tunai', style: TextStyle(color: Color(0xFF1B5E20))),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Text('Total Belanja: ${currencyFormatter.format(_totalPrice)}', style: const TextStyle(color: Color(0xFF388E3C))),
            const SizedBox(height: 16),
            TextField(
              controller: cashController,
              keyboardType: const TextInputType.numberWithOptions(decimal: false),
              decoration: InputDecoration(
                labelText: 'Uang Diterima',
                prefixText: 'Rp ',
                labelStyle: const TextStyle(color: Color(0xFF388E3C)),
                enabledBorder: OutlineInputBorder(
                  borderSide: BorderSide(color: Colors.green.shade300),
                  borderRadius: BorderRadius.circular(12),
                ),
                focusedBorder: OutlineInputBorder(
                  borderSide: BorderSide(color: Colors.green.shade700, width: 2),
                  borderRadius: BorderRadius.circular(12),
                ),
              ),
              autofocus: true,
              style: const TextStyle(color: Color(0xFF1B5E20)),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.of(context).pop(),
            child: const Text('Batal', style: TextStyle(color: Color(0xFF388E3C))),
          ),
          ElevatedButton(
            onPressed: () {
              final paidAmount = double.tryParse(cashController.text) ?? 0;
              if (paidAmount < _totalPrice) {
                ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Uang tunai tidak cukup!'), backgroundColor: Colors.red));
                return;
              }
              final change = paidAmount - _totalPrice;

              // Tutup dialog pembayaran
              Navigator.of(context).pop();

              // Tampilkan kembalian & proses transaksi
              ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Kembalian: ${currencyFormatter.format(change)}'), backgroundColor: Colors.green,));
              _processTransaction('cash');
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: Colors.green[700],
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            ),
            child: const Text('Bayar', style: TextStyle(color: Colors.white)),
          ),
        ],
      ),
    );
  }

  void _processTransaction(String paymentMethod) async {
    if (_isProcessingPayment) return; // Mencegah klik ganda

    setState(() => _isProcessingPayment = true);

    final items = _cart.map((item) => {
      'id': item.id,
      'price': item.price,
      'quantity': item.quantity,
    }).toList();

    try {
      // 1. Kirim data ke API untuk membuat transaksi di database
      final result = await ApiService.createTransaction(items, _totalPrice, paymentMethod);

      if (paymentMethod == 'cash') {
        // Untuk pembayaran tunai, langsung tampilkan struk
        if (mounted) {
          Navigator.of(context).push(MaterialPageRoute(
            builder: (context) => ReceiptScreen(transactionData: result),
          ));
        }
        // Bersihkan keranjang SETELAH struk ditampilkan
        setState(() => _cart.clear());

      } else if (paymentMethod == 'midtrans') {
        final snapToken = result['snap_token'];
        final transactionData = result; // Simpan data transaksi untuk struk nanti

        if (mounted) {
          // 2. Buka halaman pembayaran Midtrans dan TUNGGU hasilnya
          final paymentResult = await Navigator.of(context).push(
            MaterialPageRoute(
              builder: (context) => MidtransPaymentScreen(snapToken: snapToken),
            ),
          );

          // 3. Cek hasil setelah halaman Midtrans ditutup
          if (paymentResult == 'success') {
            // Jika pembayaran berhasil, baru tampilkan struk
            Navigator.of(context).push(MaterialPageRoute(
              builder: (context) => ReceiptScreen(transactionData: transactionData),
            ));
            // Bersihkan keranjang SETELAH pembayaran berhasil
            setState(() => _cart.clear());
          } else {
            // Jika pembayaran gagal atau dibatalkan, tampilkan pesan
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(content: Text('Pembayaran dibatalkan atau gagal.'), backgroundColor: Colors.orange),
            );
          }
        }
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Error: ${e.toString()}'), backgroundColor: Colors.red));
      }
    } finally {
      if (mounted) {
        setState(() => _isProcessingPayment = false);
      }
    }
  }

  // --- WIDGET BUILDERS ---

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.green[50],
      appBar: AppBar(
        title: const Text('Kasir POS', style: TextStyle(color: Colors.white, fontWeight: FontWeight.bold)),
        backgroundColor: Colors.green[700],
        elevation: 0,
        centerTitle: true,
        iconTheme: const IconThemeData(color: Colors.white),
      ),
      body: LayoutBuilder(
        builder: (context, constraints) {
          // Tentukan breakpoint untuk mengubah layout
          if (constraints.maxWidth > 700) {
            return _buildWideLayout();
          } else {
            return _buildNarrowLayout();
          }
        },
      ),
      floatingActionButton: MediaQuery.of(context).size.width <= 700
          ? FloatingActionButton.extended(
              onPressed: _cart.isEmpty ? null : _showCartBottomSheet,
              label: const Text('Keranjang', style: TextStyle(color: Colors.white)),
              icon: Badge(
                label: Text(_cart.length.toString()),
                isLabelVisible: _cart.isNotEmpty,
                child: const Icon(Icons.shopping_cart, color: Colors.white),
                backgroundColor: Colors.green[700],
              ),
              backgroundColor: Colors.green[700],
            )
          : null,
    );
  }

  Widget _buildWideLayout() {
    return Row(
      children: [
        Expanded(flex: 7, child: _buildMenuGrid()),
        Expanded(flex: 3, child: _buildCartWidget()),
      ],
    );
  }

  Widget _buildNarrowLayout() => _buildMenuGrid();

  Widget _buildMenuGrid() {
    return FutureBuilder<List<dynamic>>(
      future: _menusFuture,
      builder: (context, snapshot) {
        if (snapshot.connectionState == ConnectionState.waiting) {
          return const Center(child: CircularProgressIndicator(color: Color(0xFF388E3C)));
        }
        if (snapshot.hasError) {
          return Center(child: Text('Error: ${snapshot.error}', style: const TextStyle(color: Colors.red)));
        }
        if (!snapshot.hasData || snapshot.data!.isEmpty) {
          return const Center(child: Text('Tidak ada menu tersedia.', style: TextStyle(color: Color(0xFF388E3C))));
        }

        final menus = snapshot.data!;
        return GridView.builder(
          padding: const EdgeInsets.all(16.0),
          gridDelegate: SliverGridDelegateWithFixedCrossAxisCount(
            crossAxisCount: (MediaQuery.of(context).size.width / 180).floor().clamp(2, 5),
            crossAxisSpacing: 16.0,
            mainAxisSpacing: 16.0,
            childAspectRatio: 0.85,
          ),
          itemCount: menus.length,
          itemBuilder: (context, index) {
            return _buildMenuCard(menus[index]);
          },
        );
      },
    );
  }

  Widget _buildMenuCard(dynamic menu) {
    return Card(
      clipBehavior: Clip.antiAlias,
      elevation: 4.0,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
      color: Colors.green[100],
      child: InkWell(
        borderRadius: BorderRadius.circular(16),
        onTap: () => _addToCart(menu),
        splashColor: Colors.green[200],
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Expanded(
              child: Container(
                decoration: BoxDecoration(
                  color: Colors.green[50],
                  borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
                ),
                child: menu['image_url'] != null
                    ? ClipRRect(
                        borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
                        child: Image.network(
                          menu['image_url'],
                          fit: BoxFit.cover,
                          loadingBuilder: (context, child, loadingProgress) {
                            if (loadingProgress == null) return child;
                            return const Center(child: CircularProgressIndicator(color: Color(0xFF388E3C)));
                          },
                          errorBuilder: (context, error, stackTrace) =>
                              const Icon(Icons.no_photography_outlined, size: 40, color: Colors.grey),
                        ),
                      )
                    : const Icon(Icons.fastfood, size: 50, color: Color(0xFF388E3C)),
  
              ),
            ),
            Padding(
              padding: const EdgeInsets.all(10.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    menu['name'],
                    style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 15, color: Color(0xFF1B5E20)),
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                  ),
                  const SizedBox(height: 2),
                  Text(
                    currencyFormatter.format(double.parse(menu['price'].toString())),
                    style: const TextStyle(color: Color(0xFF388E3C), fontSize: 13, fontWeight: FontWeight.w500),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildCartWidget() {
    return Container(
      decoration: BoxDecoration(
        color: Colors.green[50],
        borderRadius: const BorderRadius.only(topLeft: Radius.circular(24)),
        boxShadow: [
          BoxShadow(
            color: Colors.green.withOpacity(0.08),
            blurRadius: 8,
            offset: const Offset(-2, 0),
          ),
        ],
      ),
      padding: const EdgeInsets.all(20.0),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          const Text('Keranjang', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: Color(0xFF1B5E20))),
          const Divider(height: 24, color: Color(0xFF388E3C)),
          Expanded(
            child: _cart.isEmpty
                ? const Center(child: Text('Keranjang masih kosong.', style: TextStyle(color: Color(0xFF388E3C))))
                : ListView.builder(
                    itemCount: _cart.length,
                    itemBuilder: (context, index) {
                      final item = _cart[index];
                      return Card(
                        margin: const EdgeInsets.symmetric(vertical: 6.0),
                        color: Colors.green[100],
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                        child: ListTile(
                          title: Text(item.name, style: const TextStyle(fontWeight: FontWeight.w600, color: Color(0xFF1B5E20))),
                          subtitle: Text(currencyFormatter.format(item.price), style: const TextStyle(color: Color(0xFF388E3C))),
                          trailing: Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              IconButton(
                                icon: const Icon(Icons.remove_circle_outline, color: Color(0xFFB71C1C)),
                                onPressed: () => _decrementQuantity(item),
                              ),
                              Text(item.quantity.toString(), style: const TextStyle(fontSize: 16, color: Color(0xFF1B5E20))),
                              IconButton(
                                icon: const Icon(Icons.add_circle_outline, color: Color(0xFF388E3C)),
                                onPressed: () => _incrementQuantity(item),
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                  ),
          ),
          const Divider(height: 24, color: Color(0xFF388E3C)),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text('Total:', style: TextStyle(fontSize: 19, fontWeight: FontWeight.bold, color: Color(0xFF1B5E20))),
              Text(
                currencyFormatter.format(_totalPrice),
                style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: Color(0xFF388E3C)),
              ),
            ],
          ),
          const SizedBox(height: 18),
          ElevatedButton(
            onPressed: _cart.isEmpty || _isProcessingPayment ? null : _showPaymentMethodDialog,
            style: ElevatedButton.styleFrom(
              backgroundColor: Colors.green[700],
              padding: const EdgeInsets.symmetric(vertical: 18),
              shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
              elevation: 2,
            ),
            child: _isProcessingPayment
                ? const SizedBox(height: 22, width: 22, child: CircularProgressIndicator(color: Colors.white))
                : const Text('BAYAR', style: TextStyle(color: Colors.white, fontSize: 17, fontWeight: FontWeight.bold)),
          ),
        ],
      ),
    );
  }

  void _showCartBottomSheet() {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.green[50],
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
      ),
      builder: (context) {
        // Gunakan StatefulBuilder agar UI di dalam bottom sheet bisa di-update
        // saat kuantitas item diubah.
        return StatefulBuilder(
          builder: (BuildContext context, StateSetter setModalState) {
            // Bungkus fungsi setState asli dengan setState dari modal
            void updateModal(Function() fn) {
              setState(fn);
              setModalState(() {});
            }

            // Buat ulang widget keranjang dengan fungsi update yang baru
            return SizedBox(
              height: MediaQuery.of(context).size.height * 0.7,
              child: Container(
                color: Colors.green[50],
                padding: const EdgeInsets.all(20.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    const Text('Keranjang', style: TextStyle(fontSize: 24, fontWeight: FontWeight.bold, color: Color(0xFF1B5E20))),
                    const Divider(height: 24, color: Color(0xFF388E3C)),
                    Expanded(
                      child: _cart.isEmpty
                          ? const Center(child: Text('Keranjang masih kosong.', style: TextStyle(color: Color(0xFF388E3C))))
                          : ListView.builder(
                              itemCount: _cart.length,
                              itemBuilder: (context, index) {
                                final item = _cart[index];
                                return Card(
                                  margin: const EdgeInsets.symmetric(vertical: 6.0),
                                  color: Colors.green[100],
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                                  child: ListTile(
                                    title: Text(item.name, style: const TextStyle(fontWeight: FontWeight.w600, color: Color(0xFF1B5E20))),
                                    subtitle: Text(currencyFormatter.format(item.price), style: const TextStyle(color: Color(0xFF388E3C))),
                                    trailing: Row(
                                      mainAxisSize: MainAxisSize.min,
                                      children: [
                                        IconButton(
                                          icon: const Icon(Icons.remove_circle_outline, color: Color(0xFFB71C1C)),
                                          onPressed: () => updateModal(() => _decrementQuantity(item)),
                                        ),
                                        Text(item.quantity.toString(), style: const TextStyle(fontSize: 16, color: Color(0xFF1B5E20))),
                                        IconButton(
                                          icon: const Icon(Icons.add_circle_outline, color: Color(0xFF388E3C)),
                                          onPressed: () => updateModal(() => _incrementQuantity(item)),
                                        ),
                                      ],
                                    ),
                                  ),
                                );
                              },
                            ),
                    ),
                    const Divider(height: 24, color: Color(0xFF388E3C)),
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        const Text('Total:', style: TextStyle(fontSize: 19, fontWeight: FontWeight.bold, color: Color(0xFF1B5E20))),
                        Text(
                          currencyFormatter.format(_totalPrice),
                          style: const TextStyle(fontSize: 22, fontWeight: FontWeight.bold, color: Color(0xFF388E3C)),
                        ),
                      ],
                    ),
                    const SizedBox(height: 18),
                    ElevatedButton(
                      onPressed: _cart.isEmpty || _isProcessingPayment ? null : _showPaymentMethodDialog,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: Colors.green[700],
                        padding: const EdgeInsets.symmetric(vertical: 18),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                        elevation: 2,
                      ),
                      child: _isProcessingPayment
                          ? const SizedBox(height: 22, width: 22, child: CircularProgressIndicator(color: Colors.white))
                          : const Text('BAYAR', style: TextStyle(color: Colors.white, fontSize: 17, fontWeight: FontWeight.bold)),
                    ),
                  ],
                ),
              ),
            );
          },
        );
      },
    );
  }
}