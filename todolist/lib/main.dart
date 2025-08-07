import 'package:flutter/material.dart';
import 'package:todolist/login_screen.dart'; 
// Import package webview untuk web dan pastikan platform diinisialisasi
import 'package:webview_flutter_platform_interface/webview_flutter_platform_interface.dart';
import 'package:webview_flutter_web/webview_flutter_web.dart'; 

void main() {
  // DAFTARKAN IMPLEMENTASI WEBVIEW SEBELUM APLIKASI DIJALANKAN
  // Ini penting agar webview tahu cara merender di platform web (Chrome)
  WebViewPlatform.instance = WebWebViewPlatform();

  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Aplikasi POS',
      theme: ThemeData(
        primarySwatch: Colors.blue,
        fontFamily: 'Poppins',
      ),
      home: const LoginScreen(),
      debugShowCheckedModeBanner: false,
    );
  }
}
