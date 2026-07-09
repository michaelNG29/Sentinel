import 'package:crovia_sentinel/core/network/api_client.dart';
import 'package:crovia_sentinel/core/network/api_exception.dart';
import 'package:crovia_sentinel/core/utils/json.dart';
import 'package:crovia_sentinel/models/agency.dart';
import 'package:dio/dio.dart';

class AgencyService {
  AgencyService(this._client);

  final ApiClient _client;

  Future<List<Agency>> all() async {
    try {
      final response = await _client.dio.get('/agencies');
      return laravelList(response.data).map(Agency.fromJson).toList();
    } on DioException catch (error) {
      throw ApiException.fromDio(error);
    }
  }
}
