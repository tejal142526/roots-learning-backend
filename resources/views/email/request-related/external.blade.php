@extends('layouts.email.master')
@section('content')
<table style="width:100%;background-color: #fff;padding:45px; border:2px solid #282828;border-bottom: none;border-radius: 46px 0 0 0;">
    <tr>
        <td>
            <p style="font-family: 'Roboto', sans-serif; margin: 0; margin-bottom: 20px; color: #282828;line-height: 26px;">Dear {{ $response->request->name }}, </p>
            <p style="font-family: 'Roboto', sans-serif; color: #282828;line-height: 26px;">We are delighted to have received your query related to "Request for Trading/Leasing/One-way" category. We are more than delighted to take this opportunity to connect and take this proposition forward. One of our team members will contact you shortly.</p>
            <p style="font-family: 'Roboto', sans-serif; color: #282828;line-height: 26px;">Find details furnished by you:</p>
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
    <tr>
        <td>
            <p style="font-family: 'Roboto', sans-serif; margin-bottom: 0; color: #282828;">In case of any delay, please follow up with us at <a href="https://www.linkedin.com/company/arconcontainers/" target="_blank" style="font-family: 'Roboto', sans-serif; font-weight: 600; color: #282828;text-decoration: none;">LinkedIn</a>.</p>
        </td>
    </tr>
</table>
@endsection