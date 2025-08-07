import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class ApiService {
  // PASTIKAN URL INI BENAR SESUAI PLATFORM ANDA
  // Untuk Chrome: 'http://127.0.0.1:8000/api/'
  // Untuk Emulator Android: 'http://10.0.2.2:8000/api/'
  static const String _baseUrl = 'http://127.0.0.1:8000/api/';

  // Fungsi login (tetap sama)
  static Future<Map<String, dynamic>> login(String email, String password) async {
    final response = await http.post(
      Uri.parse('${_baseUrl}login'),
      headers: <String, String>{
        'Content-Type': 'application/json; charset=UTF-8',
        'Accept': 'application/json',
      },
      body: jsonEncode(<String, String>{
        'email': email,
        'password': password,
      }),
    );

    final responseData = jsonDecode(response.body);

    if (response.statusCode == 200) {
      return {
        'token': responseData['access_token'],
        'user': responseData['user'],
      };
    } else {
      throw Exception(responseData['message'] ?? 'Gagal untuk login.');
    }
  }

  // Fungsi untuk mengambil daftar menu (tetap sama)
  static Future<List<dynamic>> getMenus() async {
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('token');

    if (token == null) {
      throw Exception('Token tidak ditemukan. Silakan login kembali.');
    }

    final response = await http.get(
      Uri.parse('${_baseUrl}menus'),
      headers: {
        'Accept': 'application/json',
        'Authorization': 'Bearer $token',
      },
    );

    if (response.statusCode == 200) {
      return jsonDecode(response.body);
    } else {
      throw Exception('Gagal memuat menu dari server.');
    }
  }

  static Future<Map<String, dynamic>> createTransaction(
      List<Map<String, dynamic>> items, 
      double totalAmount, 
      String paymentMethod) async {
        
    final prefs = await SharedPreferences.getInstance();
    final token = prefs.getString('token');

    if (token == null) {
      throw Exception('Token tidak ditemukan. Silakan login kembali.');
    }

    final response = await http.post(
      Uri.parse('${_baseUrl}transactions'),
      headers: {
        'Content-Type': 'application/json; charset=UTF-8',
        'Accept': 'application/json',
        'Authorization': 'Bearer $token',
      },
      body: jsonEncode({
        'items': items,
        'total_amount': totalAmount,
        'payment_method': paymentMethod,
      }),
    );
    
    final responseData = jsonDecode(response.body);

    // Status 201 berarti 'Created'
    if (response.statusCode == 201) {
      return responseData;
    } else {
      throw Exception(responseData['message'] ?? 'Gagal membuat transaksi.');
    }
  }
}
