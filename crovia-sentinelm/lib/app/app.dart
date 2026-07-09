import 'package:crovia_sentinel/app/app_shell.dart';
import 'package:crovia_sentinel/app/theme.dart';
import 'package:crovia_sentinel/features/auth/pages/auth_page.dart';
import 'package:crovia_sentinel/features/auth/pages/splash_page.dart';
import 'package:crovia_sentinel/state/auth_controller.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

class CroviaApp extends ConsumerWidget {
  const CroviaApp({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final auth = ref.watch(authControllerProvider);

    return MaterialApp(
      title: 'Crovia Sentinel',
      debugShowCheckedModeBanner: false,
      theme: CroviaTheme.light(),
      home: auth.when(
        loading: () => const SplashPage(),
        error: (_, _) => const AuthPage(),
        data: (state) {
          if (state.isAuthenticated) {
            return const AppShell();
          }

          return const AuthPage();
        },
      ),
    );
  }
}
