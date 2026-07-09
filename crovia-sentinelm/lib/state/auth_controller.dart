import 'package:crovia_sentinel/models/user.dart';
import 'package:crovia_sentinel/state/providers.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

class AuthState {
  const AuthState({this.user, this.token});

  final User? user;
  final String? token;

  bool get isAuthenticated => user != null && token != null && token!.isNotEmpty;

  static const unauthenticated = AuthState();
}

final authControllerProvider =
    AsyncNotifierProvider<AuthController, AuthState>(AuthController.new);

class AuthController extends AsyncNotifier<AuthState> {
  @override
  Future<AuthState> build() async {
    final storage = ref.read(tokenStorageProvider);
    final token = await storage.readToken();

    if (token == null || token.isEmpty) {
      return AuthState.unauthenticated;
    }

    try {
      final user = await ref.read(authServiceProvider).me();
      return AuthState(user: user, token: token);
    } catch (_) {
      await storage.clear();
      return AuthState.unauthenticated;
    }
  }

  Future<void> login({required String email, required String password}) async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(() async {
      final session = await ref
          .read(authServiceProvider)
          .login(email: email, password: password);
      await ref.read(tokenStorageProvider).writeToken(session.token);
      return AuthState(user: session.user, token: session.token);
    });
  }

  Future<void> register({
    required String firstName,
    required String lastName,
    required String phone,
    required String email,
    required String gender,
    required String password,
  }) async {
    state = const AsyncLoading();
    state = await AsyncValue.guard(() async {
      final session = await ref.read(authServiceProvider).register(
            firstName: firstName,
            lastName: lastName,
            phone: phone,
            email: email,
            gender: gender,
            password: password,
          );
      await ref.read(tokenStorageProvider).writeToken(session.token);
      return AuthState(user: session.user, token: session.token);
    });
  }

  Future<void> logout() async {
    await ref.read(authServiceProvider).logout();
    await ref.read(tokenStorageProvider).clear();
    state = const AsyncData(AuthState.unauthenticated);
  }
}
