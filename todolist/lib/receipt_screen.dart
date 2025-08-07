import 'package:flutter/material.dart';
import 'package:intl/intl.dart';

class ReceiptScreen extends StatelessWidget {
  final Map<String, dynamic> transactionData;
  const ReceiptScreen({super.key, required this.transactionData});

  @override
  Widget build(BuildContext context) {
    final transaction = transactionData['transaction'];
    final details = transaction['details'] as List;
    final currencyFormatter = NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);

    // Fungsi aman untuk konversi ke double
    double toDouble(dynamic value) {
      return double.parse(value.toString());
    }

    // Data resto (dummy, bisa diganti sesuai kebutuhan)
    const restoName = "Restoran Hijau Sejahtera";
    const restoEmail = "info@restoranhijau.com";
    const restoPhone = "0812-3456-7890";
    const restoAddress = "Jl. Mawar No. 123, Jakarta";

    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.green[700],
        elevation: 0,
        title: const Text('Struk Pembayaran', style: TextStyle(color: Colors.white)),
        centerTitle: true,
        automaticallyImplyLeading: false,
      ),
      body: Center(
        child: Container(
          constraints: const BoxConstraints(maxWidth: 400),
          margin: const EdgeInsets.symmetric(vertical: 24, horizontal: 8),
          padding: const EdgeInsets.all(20),
          decoration: BoxDecoration(
            color: Colors.white,
            border: Border.all(color: Colors.green, width: 2),
            borderRadius: BorderRadius.circular(16),
            boxShadow: [
              BoxShadow(
                color: Colors.green.withOpacity(0.08),
                blurRadius: 12,
                offset: const Offset(0, 4),
              ),
            ],
          ),
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              // Header Resto
              Column(
                children: [
                  Icon(Icons.restaurant_menu, color: Colors.green[700], size: 48),
                  const SizedBox(height: 8),
                  Text(
                    restoName,
                    style: TextStyle(
                      fontSize: 22,
                      fontWeight: FontWeight.bold,
                      color: Colors.green[800],
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(restoEmail, style: TextStyle(color: Colors.green[700], fontSize: 14)),
                  Text(restoPhone, style: TextStyle(color: Colors.green[700], fontSize: 14)),
                  Text(restoAddress, style: TextStyle(color: Colors.green[700], fontSize: 14)),
                ],
              ),
              const SizedBox(height: 18),
              Divider(color: Colors.green[300], thickness: 1),
              const SizedBox(height: 10),
              // Status
              Column(
                children: [
                  Icon(Icons.check_circle, color: Colors.green[700], size: 48),
                  const SizedBox(height: 8),
                  const Text(
                    'Transaksi Berhasil',
                    style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold, color: Colors.green),
                  ),
                ],
              ),
              const SizedBox(height: 16),
              // Info Transaksi
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('No. Invoice:', style: TextStyle(color: Colors.black87)),
                  Text(transaction['invoice_number'], style: const TextStyle(fontWeight: FontWeight.bold)),
                ],
              ),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Tanggal:', style: TextStyle(color: Colors.black87)),
                  Text(
                    DateFormat('dd MMMM yyyy, HH:mm').format(DateTime.parse(transaction['created_at'])),
                    style: const TextStyle(fontWeight: FontWeight.bold),
                  ),
                ],
              ),
              const SizedBox(height: 10),
              Divider(color: Colors.green[300], thickness: 1),
              const SizedBox(height: 6),
              // Detail Item
              Align(
                alignment: Alignment.centerLeft,
                child: Text(
                  'Detail Item',
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    color: Colors.green[800],
                    fontSize: 16,
                  ),
                ),
              ),
              const SizedBox(height: 6),
              Container(
                decoration: BoxDecoration(
                  color: Colors.green[50],
                  borderRadius: BorderRadius.circular(8),
                ),
                constraints: const BoxConstraints(maxHeight: 180),
                child: ListView.separated(
                  shrinkWrap: true,
                  itemCount: details.length,
                  separatorBuilder: (_, __) => Divider(color: Colors.green[100], height: 1),
                  itemBuilder: (context, index) {
                    final item = details[index];
                    return Padding(
                      padding: const EdgeInsets.symmetric(vertical: 6, horizontal: 4),
                      child: Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Expanded(
                            child: Text(
                              item['menu']['name'],
                              style: const TextStyle(fontSize: 15, color: Colors.black87),
                              overflow: TextOverflow.ellipsis,
                            ),
                          ),
                          Text(
                            '${item['quantity']} x ${currencyFormatter.format(toDouble(item['price']))}',
                            style: const TextStyle(fontSize: 14, color: Colors.black54),
                          ),
                          const SizedBox(width: 8),
                          Text(
                            currencyFormatter.format(item['quantity'] * toDouble(item['price'])),
                            style: const TextStyle(fontWeight: FontWeight.bold, color: Colors.green),
                          ),
                        ],
                      ),
                    );
                  },
                ),
              ),
              const SizedBox(height: 10),
              Divider(color: Colors.green[300], thickness: 1),
              // Total
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text('Total', style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.black)),
                  Text(
                    currencyFormatter.format(toDouble(transaction['total_amount'])),
                    style: const TextStyle(fontSize: 18, fontWeight: FontWeight.bold, color: Colors.green),
                  ),
                ],
              ),
              const SizedBox(height: 24),
              // Tombol Transaksi Baru
              SizedBox(
                width: double.infinity,
                child: ElevatedButton.icon(
                  onPressed: () {
                    Navigator.of(context).popUntil((route) => route.isFirst);
                  },
                  icon: const Icon(Icons.add, color: Colors.white),
                  label: const Text('Buat Transaksi Baru', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.green[700],
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
