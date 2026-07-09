import 'package:crovia_sentinel/app/theme.dart';
import 'package:crovia_sentinel/core/widgets/app_feedback.dart';
import 'package:crovia_sentinel/core/widgets/loading_button.dart';
import 'package:crovia_sentinel/state/auth_controller.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

class LoginPage extends ConsumerStatefulWidget {
  const LoginPage({super.key, required this.onRegisterRequested});

  final VoidCallback onRegisterRequested;

  @override
  ConsumerState<LoginPage> createState() => _LoginPageState();
}

class _LoginPageState extends ConsumerState<LoginPage> {
  final _formKey = GlobalKey<FormState>();
  final _email = TextEditingController();
  final _password = TextEditingController();

  @override
  void dispose() {
    _email.dispose();
    _password.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) {
      return;
    }

    await ref.read(authControllerProvider.notifier).login(
          email: _email.text.trim(),
          password: _password.text,
        );

    final auth = ref.read(authControllerProvider);
    if (mounted && auth.hasError) {
      showAppMessage(context, errorMessage(auth.error!), error: true);
    }
  }

  @override
  Widget build(BuildContext context) {
    final loading = ref.watch(authControllerProvider).isLoading;

    return Scaffold(
      backgroundColor: CroviaTheme.navy,
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [

              const SizedBox(height: 40),

              Container(
                height: 74,
                width: 74,
                decoration: BoxDecoration(
                  color: CroviaTheme.orange,
                  borderRadius: BorderRadius.circular(22),
                ),
                child: const Icon(Icons.shield, color: Colors.white, size: 42),
              ),

              const SizedBox(height: 28),

              Text(
                'Crovia Sentinel',
                style: Theme.of(context).textTheme.headlineMedium?.copyWith(
                      color: Colors.white,
                      fontWeight: FontWeight.w900,
                    ),
              ),

              const SizedBox(height: 8),

              const Text(
                'Connectez-vous avec le meme compte que le site public.',
                style: TextStyle(color: Colors.white70, height: 1.4),
              ),

              const SizedBox(height: 32),

              Card(
                child: Padding(
                  padding: const EdgeInsets.all(18),
                  child: Form(
                    key: _formKey,
                    child: Column(
                      children: [
                        TextFormField(
                          controller: _email,
                          keyboardType: TextInputType.emailAddress,
                          decoration: const InputDecoration(labelText: 'Email'),
                          validator: (value) {
                            if (value == null || !value.contains('@')) {
                              return 'Email invalide';
                            }
                            return null;
                          },
                        ),
                        const SizedBox(height: 14),
                        TextFormField(
                          controller: _password,
                          obscureText: true,
                          decoration:
                              const InputDecoration(labelText: 'Mot de passe'),
                          validator: (value) {
                            if (value == null || value.length < 8) {
                              return 'Minimum 8 caracteres';
                            }
                            return null;
                          },
                        ),
                        const SizedBox(height: 20),
                        LoadingButton(
                          label: 'Connexion',
                          loading: loading,
                          onPressed: _submit,
                        ),
                      ],
                    ),
                  ),
                ),
              ),

              const SizedBox(height: 16),

              Center(
                child: TextButton(
                  onPressed: widget.onRegisterRequested,
                  child: const Text(
                    'Creer un compte citoyen',
                    style: TextStyle(
                      color: Colors.white,
                      fontWeight: FontWeight.w800,
                    ),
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
