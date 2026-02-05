<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stakeholder Alert</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body style="margin:0; padding:0; background-color:#f5f5f5; font-family: Arial, Helvetica, sans-serif;">
    <center>
        <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f5f5; padding: 30px 0;">
            <tr>
                <td align="center">
                    <table width="500" cellpadding="0" cellspacing="0"
                        style="
                            background-color: #ffffff;
                            background-image: url('https://retailanalytics.qdegrees.com/bg-img.png');
                            background-position: top center;
                            background-repeat: no-repeat;
                            background-size: cover;
                            border-radius: 8px;
                            overflow: hidden;
                            box-shadow: 0 0 10px rgba(0,0,0,0.05);
                        ">

                        <!-- Logo -->
                        <tr>
                            <td align="center" style="padding: 30px 0 10px;">
                                <img src="{{ asset('qd-logo.svg') }}" alt="QDegrees Logo" width="120"
                                    style="display: block;">
                            </td>
                        </tr>

                        <!-- Content -->
                        <tr>
                            <td style="padding: 0 25px 40px; text-align: left; color: #333333;">

                                <p style="font-size: 16px; line-height: 1.6; margin-bottom: 15px;">
                                    Dear Stakeholder,
                                </p>

                                <p style="font-size: 16px; line-height: 1.6; margin-bottom: 15px;">
                                    This email is to formally notify you that an employee has reached a&nbsp;
                                    <strong>{{ strtoupper($actionLevel) }}</strong>&nbsp;
                                    threshold under the Agent Behaviour VOC policy.
                                </p>

                                <!-- Details Table -->
                                <table width="100%" cellpadding="8" cellspacing="0"
                                    style="border-collapse: collapse; margin: 20px 0; font-size: 15px;">
                                    <tr>
                                        <td style="border: 1px solid #dddddd; background-color: #f7f7f7; width: 40%;">
                                            <strong>Employee ID</strong>
                                        </td>
                                        <td style="border: 1px solid #dddddd;">
                                            {{ $empId }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="border: 1px solid #dddddd; background-color: #f7f7f7;">
                                            <strong>Action Level</strong>
                                        </td>
                                        <td style="border: 1px solid #dddddd;">
                                            {{ $actionLevel }}
                                        </td>
                                    </tr>
                                </table>

                                <p style="font-size: 16px; line-height: 1.6; margin-bottom: 15px;">
                                    Please find the attached document containing the detailed VOC records
                                    that resulted in this action.
                                </p>

                                <p style="font-size: 16px; line-height: 1.6;">
                                    Kindly review and take the necessary corrective measures.
                                </p>

                                <p style="font-size: 16px; line-height: 1.6; margin-top: 25px;">
                                    Regards,<br>
                                    <strong>{{ config('app.name') }}</strong><br>
                                    Compliance & Quality Team
                                </p>

                            </td>
                        </tr>

                    </table>
                </td>
            </tr>
        </table>
    </center>
</body>

</html>
