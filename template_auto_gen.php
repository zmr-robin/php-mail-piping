<?php 
$templateAutoResponse = "
<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <title>Ticket Created</title>
</head>
<body style='margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, Helvetica, sans-serif;'>
    
    <table width='100%' cellpadding='0' cellspacing='0' style='background-color:#f4f6f8; padding:20px 0;'>
        <tr>
            <td align='center'>

                <!-- Container -->
                <table width='600' cellpadding='0' cellspacing='0' style='background-color:#ffffff; border-radius:6px; overflow:hidden;'>

                    <!-- Header -->
                    <tr>
                        <td style='background-color:#0e67dc; padding:20px; text-align:center;'>
                            <h1 style='margin:0; color:#ffffff; font-size:24px;'>
                                Ticket Created
                            </h1>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style='padding:30px; color:#333333; font-size:14px; line-height:1.6;'>
                            <p style='margin-top:0;'>
                                A ticket has been created for your request.
                            </p>

                            <p>
                                This is an automatically generated email.  
                                Please wait for a response from our support team.
                            </p>

                            <!-- User Content -->
                            <table width='100%' cellpadding='10' cellspacing='0' style='margin:20px 0; background-color:#f9fafb; border:1px solid #e0e0e0;'>
                                <tr>
                                    <td style='font-size:13px; color:#555555;'>
                                        <strong>Your message:</strong><br><br>
                                        ".$this->ticket->ticketBody."
                                    </td>
                                </tr>
                            </table>

                            <p style='margin-bottom:0;'>
                                Thank you!<br>
                                <strong>Support Team</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style='background-color:#f0f0f0; padding:15px; text-align:center; font-size:12px; color:#777777;'>
                            Ticket-System - This email was sent automatically
                        </td>
                    </tr>

                </table>
                <!-- /Container -->

            </td>
        </tr>
    </table>

</body>
</html>
";