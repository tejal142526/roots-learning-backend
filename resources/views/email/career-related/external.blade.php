@extends('layouts.email.master')
@section('content')
<table style="width:100%;background-color: #fff;padding:45px; border:2px solid #282828;border-bottom: none;border-radius: 46px 0 0 0;">
    <tr>
        <td>
            <p style="font-family: 'Roboto', sans-serif; margin: 0; margin-bottom: 20px; color: #282828;line-height: 26px;">Dear {{ $response->request->name }}, </p>
            <p style="font-family: 'Roboto', sans-serif; color: #282828;line-height: 26px;">Thank you for showing your interest in pursuing careers at Arcon Container. We will notify the relevant team and upon evaluation they will contact you for further processing.</p>
        </td>
    </tr>
    <tr>
        <td>
            <table style="width:100%;background-color: #fff;padding:0 10px;border: none;border-left:2px solid #f05f25;">
                <tr>
                    <td style="font-family: 'Roboto', sans-serif;" colspan="2">
                        <p style="font-family: 'Roboto', sans-serif;margin-bottom: 5px;margin-top:5px; color: #282828;">Your Enquiry/Comments: {{ $response->request->message }}</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endsection