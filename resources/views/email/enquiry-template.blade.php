<html>

<body >
    <table rules="all" style="border-color: #666; width:40%" cellpadding="10">
        @if(!empty($mailData->source))
        <tr>
            <td><strong>Source:</strong></td><td>{{$mailData->source}}</td>
        </tr>
        @endif
        @if(!empty($mailData->subject))
        <tr>
            <td><strong>Subject:</strong></td><td>{{$mailData->subject}}</td>
        </tr>
        @endif

        @if(!empty($mailData->userType))
        <tr>
            <td><strong>I am:</strong></td><td>{{$mailData->userType}}</td>
        </tr>
        @endif
        @if(!empty($mailData->name))
        <tr>
            <td><strong>Name:</strong> </td><td>{{$mailData->name}}</td>
        </tr>
        @endif
        @if(!empty($mailData->email))
        <tr>
            <td><strong>Email:</strong></td><td>{{$mailData->email}}</td>
        </tr>
        @endif
        @if(!empty($mailData->phone))
        <tr>
            <td><strong>Phone:</strong></td><td>{{$mailData->phone}}</td>
        </tr>
        @endif
        @if(!empty($mailData->city))
        <tr>
            <td><strong>City:</strong></td><td>{{$mailData->city}}</td>
        </tr>
        @endif
        @if(!empty($mailData->message))
        <tr>
            <td><strong>Message:</strong></td><td>{{$mailData->message}}</td>
        </tr>
        @endif
    </table>
</body>

</html>