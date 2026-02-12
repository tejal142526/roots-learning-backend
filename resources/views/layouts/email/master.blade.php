<!doctype html>
<html>
    <head>
        <title>Root Learning</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    </head>
    <body style="width: 100%;max-width:800px;margin: auto;border: 1px solid transparent;background-color: #FFF;padding: 5px;">
        <table style="width:100%;padding:15px 0;">
            <tr>
                <td align="left" width="35%">
                    <a style="text-decoration: none;color:#936C43;" href="#" target="_blank">
                        <img style="height:30px" src="{{asset('assets/images/email-template/logo.png')}}" alt="logo">
                    </a>
                </td>
                <td width="10%">&nbsp;</td>
                <td align="right" style="text-align: right; float: right; padding-top: 15px;" width="50%">
                    <a href="https://www.linkedin.com/company/arconcontainers/" target="_blank" style="display: inline-block;margin-right: 5px;">
                        <img style="height: 15px;" src="{{asset('assets/images/email-template/linkedin-1.png')}}" alt="LinkedIn">
                    </a>
                    <a href="https://www.facebook.com/arconcontainer/" target="_blank" style="display: inline-block;margin-right: 5px;">
                        <img style="height: 15px;" src="{{asset('assets/images/email-template/facebook-1.png')}}" alt="Facebook">
                    </a>
                    <a href="https://instagram.com/arconcontainer?igshid=YmMyMTA2M2Y=" target="_blank" style="display: inline-block;margin-right: 5px;">
                        <img style="height: 15px;" src="{{asset('assets/images/email-template/instagram-1.png')}}" alt="Instagram">
                    </a>
                    <a href="https://twitter.com/arconcontainer?s=21&t=ZHYLAXdi7IYmmqc4V1heWg/" target="_blank" style="display: inline-block;">
                        <img style="height: 15px;" src="{{asset('assets/images/email-template/twitter-1.png')}}" alt="Twitter">
                    </a>
                </td>
            </tr>
        </table>
        @yield('content')
        <table style="width:100%;background-image: url('{{asset('assets/images/email-template/container.jpg')}}');background-size:100% 100%;background-repeat: no-repeat; background-position:center;padding:75px;text-align:center;border-radius: 0 0 46px 0;border: 2px solid #282828;display: block;overflow: hidden;">
            <tr>
                <td></td>
            </tr>
        </table>
    </body>
</html>