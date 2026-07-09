import 'package:crovia_sentinel/core/network/api_client.dart';
import 'package:crovia_sentinel/core/network/api_exception.dart';
import 'package:crovia_sentinel/core/utils/json.dart';
import 'package:crovia_sentinel/models/missing_person.dart';
import 'package:dio/dio.dart';

class MissingPersonService {
  MissingPersonService(this._client);

  final ApiClient _client;

  Future<List<MissingPerson>> all() async {
    try {
      final response = await _client.dio.get('/missing-persons');
      return laravelList(response.data).map(MissingPerson.fromJson).toList();
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }

  Future<MissingPerson> create(Map<String, dynamic> payload) async {
    try {
      final response = await _client.dio.post('/missing-persons', data: payload);
      return MissingPerson.fromJson(laravelObject(response.data));
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }
}
