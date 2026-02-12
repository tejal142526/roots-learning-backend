@extends('layouts.email.master')
@section('content')
<table style="width:100%;background-color: #fff;padding:45px; border:2px solid #282828;border-bottom: none;border-radius: 46px 0 0 0;">
    <tr>
        <td>
            <p style="font-family: 'Roboto', sans-serif; margin: 0; margin-bottom: 20px; color: #282828;line-height: 26px;">Dear Team, </p>
            <p style="font-family: 'Roboto', sans-serif; color: #282828;line-height: 26px;">An enquiry has been received on {{ $date }} from Arcon website related to "Request for Trading/Leasing/One-way" category. Please treat this as an opportunity to new business and try to reach out to the user.</p>
            <p style="font-family: 'Roboto', sans-serif; color: #282828;line-height: 26px;">Below information has been furnished by user:</p>
        </td>
    </tr>
    <tr>
        <td>
            <table style="width:100%;background-color: #fff;padding:0 10px;border: none;border-left:2px solid #f05f25;">
                <tr>
                    <td style="font-family: 'Roboto', sans-serif;" colspan="2">
                        <p style="font-family: 'Roboto', sans-serif; margin-top:5px; color: #282828;"><b>Name</b>: {{ $response->request->name }}</p>
                        <p style="font-family: 'Roboto', sans-serif;margin-bottom: 0; color: #282828;"><b>Email</b>: <a style="color: #282828; text-decoration: none;" href="mailto:{{ $response->request->email }}">{{ $response->request->email }}</a></p>
                        <p style="font-family: 'Roboto', sans-serif;margin-bottom: 0; color: #282828;"><b>Mobile</b>: <a style="color: #282828; text-decoration: none;" href="tel:{{ $response->request->phone }}">{{ $response->request->phone }}</a></p>
                        <p style="font-family: 'Roboto', sans-serif;margin-bottom: 5px; color: #282828;"><b>Comments</b>: {{ $response->request->message }}</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endsection