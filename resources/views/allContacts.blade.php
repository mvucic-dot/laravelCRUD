@extends("layout")

@section("pageContent")

<div class="container mt-4">

    <h2 class="mb-4">All Contacts</h2>


    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Actions</th>
            </tr>
            </thead>

            <tbody>
                @foreach($allContacts as $contact)
                    <tr>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->subject }}</td>
                        <td>{{ $contact->message }}</td>
                        <td>
                            
                            <a href="{{ route('contact.delete', ['contact' => $contact->id]) }}" class=" btn btn-danger mb-1">Delete</a>
                            <a href="" class=" btn btn-primary">Update</a>

                        </td>
                    </tr>
                @endforeach
            </tbody>
    </table>

</div>

@endsection