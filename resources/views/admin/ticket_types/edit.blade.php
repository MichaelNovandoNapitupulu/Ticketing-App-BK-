<x-layouts.admin title="Edit Tipe Tiket">

    @if ($errors->any())
        <div class="alert alert-error mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.ticket-types.update', $ticketType->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-control mb-4">
            <label class="label">Nama Tipe Tiket</label>
            <input type="text" name="nama" class="input input-bordered" value="{{ $ticketType->nama }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.ticket-types.index') }}" class="btn btn-ghost">Batal</a>
    </form>

</x-layouts.admin>
