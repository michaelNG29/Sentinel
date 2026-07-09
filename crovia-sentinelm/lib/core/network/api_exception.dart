import 'package:dio/dio.dart';

class ApiException implements Exception {
  ApiException(this.message, {this.statusCode, this.errors = const {}});

  final String message;
  final int? statusCode;
  final Map<String, List<String>> errors;

  factory ApiException.fromDio(DioException error) {
    final response = error.response;
    final data = response?.data;
    var message = 'Une erreur est survenue.';
    final errors = <String, List<String>>{};

    if (data is Map<String, dynamic>) {
      final rawMessage = data['message'];
      if (rawMessage is String && rawMessage.trim().isNotEmpty) {
        message = rawMessage;
      }

      final rawErrors = data['errors'];
      if (rawErrors is Map) {
        rawErrors.forEach((key, value) {
          if (value is List) {
            errors[key.toString()] =
                value.map((item) => item.toString()).toList();
          } else if (value != null) {
            errors[key.toString()] = [value.toString()];
          }
        });
      }
    } else if (error.message != null) {
      message = error.message!;
    }

    if (errors.isNotEmpty) {
      message = errors.values.first.first;
    }

    return ApiException(
      message,
      statusCode: response?.statusCode,
      errors: errors,
    );
  }

  @override
  String toString() => message;
}
