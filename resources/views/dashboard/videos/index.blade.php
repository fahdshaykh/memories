@extends('dashboard.layouts.admin')

@section('script')

<script src="{{asset('admin/assets/bundles/datatables/datatables.min.js')}}"></script>
<script src="{{asset('admin/assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('admin/assets/js/page/datatables.js')}}"></script>

@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Video List</h4>
                    <a href="{{ route('videos.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Add Video
                    </a>
                </div>
                <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="save-stage" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Serial #</th>
                            <th>Title</th>
                            <th>Video</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $serial = 1; ?>
                    @foreach($videos as $row)
                        <tr>
                            <td>{{$serial}}</td>
                            <td>{{$row->title}}</td>
                            <td>
                                @if($row->video_file)
                                    <video width="120" height="72" preload="metadata" style="object-fit: cover; background: #000;">
                                        <source src="{{ asset('storage/' . $row->video_file) }}" type="video/mp4">
                                    </video>
                                @else
                                    <span class="text-muted small">No video</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $row->status ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $row->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                            <div class="btn-group align-top">
                                
                                <button class="btn btn-default"><a href="{{ route('videos.edit', ['video' => $row->id]) }}"><i class="fas fa-pen" style="font-size:15px;"></i></a></button>
                            
                            
                                <form method="post" action="{{ route('videos.destroy', ['video' => $row->id]) }}" class="user-delete-btn"
                                onsubmit="return confirm('Are You Sure Want To Delete?');">
                                @method('DELETE')
                                @csrf
                                <button class="btn btn-default" type="submit">
                                    <i class="fas fa-trash-alt" style="font-size:15px;color:red"></i></button>
                                </form>
                                
                            </div>

                            </td>
                        </tr>
                        <?php $serial++; ?>
                    @endforeach
                    </tbody>
                    </table>
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>

function changeCategoryStatus(_this, id) {

    var status = $(_this).prop('checked') == true ? 1 : 0;

    $.ajax({
        url: "{{url('category-status')}}",
        type: 'GET',
        data: {
            id: id,
            status: status 
        },

        success: function (result) {
            $("#status-success").show();
            $("#status-success").html(result.success);
            setTimeout(function() {
            $("#status-success").hide()
            }, 3000);

        }
    });
}
</script>