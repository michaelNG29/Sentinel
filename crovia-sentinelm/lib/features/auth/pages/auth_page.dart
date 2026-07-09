import 'package:crovia_sentinel/features/auth/pages/login_page.dart';
import 'package:crovia_sentinel/features/auth/pages/register_page.dart';
import 'package:flutter/material.dart';

class AuthPage extends StatefulWidget {
  const AuthPage({super.key});

  @override
  State<AuthPage> createState() => _AuthPageState();
}

class _AuthPageState extends State<AuthPage> {
  var _register = false;

  @override
  Widget build(BuildContext context) {
    return _register
        ? RegisterPage(onLoginRequested: () => setState(() => _register = false))
        : LoginPage(onRegisterRequested: () => setState(() => _register = true));
  }
}
