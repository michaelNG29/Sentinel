import 'package:crovia_sentinel/core/network/api_client.dart';
import 'package:crovia_sentinel/core/network/api_exception.dart';
import 'package:crovia_sentinel/core/utils/json.dart';
import 'package:crovia_sentinel/models/auth_session.dart';
import 'package:crovia_sentinel/models/user.dart';
import 'package:dio/dio.dart';

class AuthService {
  AuthService(this._client);

  final ApiClient _client;

  Future<AuthSession> login({
    required String email,
    required String password,
  }) async {
    try {
      final response = await _client.dio.post(
        '/login',
        data: {'email': email, 'password': password},
      );
      return AuthSession.fromJson(asJsonMap(response.data));
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }

  Future<AuthSession> register({
    required String firstName,
    required String lastName,
    required String phone,
    required String email,
    required String gender,
    required String password,
  }) async {
    try {
      final response = await _client.dio.post(
        '/register',
        data: {
          'first_name': firstName,
          'last_name': lastName,
          'phone': phone,
          'email': email,
          'gender': gender,
          'password': password,
          'password_confirmation': password,
        },
      );
      return AuthSession.fromJson(asJsonMap(response.data));
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }

  Future<User> me() async {
    try {
      final response = await _client.dio.get('/me');
      return User.fromJson(asJsonMap(asJsonMap(response.data)['user']));
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }

  Future<void> logout() async {
    try {
      await _client.dio.post('/logout');
    } on DioException catch (_) {
      return;
    }
  }
}
