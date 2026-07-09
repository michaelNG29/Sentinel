import 'package:flutter/material.dart';

void showAppMessage(BuildContext context, String message, {bool error = false}) {
  ScaffoldMessenger.of(context).showSnackBar(
    SnackBar(
      content: Text(message),
      behavior: SnackBarBehavior.floating,
      backgroundColor: error ? const Color(0xFFDC2626) : const Color(0xFF16A34A),
    ),
  );
}

String errorMessage(Object error) {
  final text = error.toString();
  return text.replaceFirst('Exception: ', '');
}
