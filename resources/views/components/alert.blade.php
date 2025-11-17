@props(['type'=>'success','msg'=>''])
@if($msg)
    <div class="alert alert-{{ $type }} alert-dismissible fade show mt-2 auto-dismiss" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
        {{ $msg }}
       
    </div>
@endif