<!DOCTYPE html>
<html>
<head>
    <title>Registration Confirmation</title>
</head>
<body>
   

   <p>You have been nominated by &nbsp;<strong>{{ $nomineeData['name'] }} </strong>&nbsp;in your organization to attend &nbsp; {{ $nomineeData['article_title'] }} &nbsp;scheduled on <strong>{{ $nomineeData['start_date'] }} </strong>&nbsp; at {{ $nomineeData['start_time'] }}&nbsp;  <br>
    This is your confirmed registration for the event.  A separate email with the RSVP and meeting link will be sent closer to the event date.  

   </p>

     <p>We look forward to seeing you at the event!</p> 
</body>
</html>
 