import 'package:crovia_sentinel/core/utils/json.dart';
import 'package:crovia_sentinel/models/user.dart';

class AuthSession {
  const AuthSession({required this.user, required this.token});

  final User user;
  final String token;

  factory AuthSession.fromJson(JsonMap json) {
    return AuthSession(
      user: User.fromJson(asJsonMap(json['user'])),
      token: '${json['token'] ?? ''}',
    );
  }
}
