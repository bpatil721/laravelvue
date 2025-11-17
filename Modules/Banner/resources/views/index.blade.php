<x-backend::layouts.master>
    <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header  d-flex justify-content-between">
                  <h2 class="card-title">Banner List</h2><a role="button" class="btn btn-primary" href="{{route('admin.banner.create')}}"  >Add Banner </a>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                  <table id="example2" class="table table-bordered table-hover">
                    <thead>
                    <tr>
                      <th>Name</th>
                      <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                      @forelse($banners as $banner)
                        <tr>
                          <td>{{ $banner['name']}}</td>
                          <td><img src="{{ $banner['image']}}" width="50" ></td>
                          <td>{{$banner['status'] ==1 ?'Active':'Inactive'}}</td>
                        </tr>
                      @empty
                      <tr>
                          <td>NO record found</td>
                      </tr>
                      @endforelse
                    </tfoot>
                  </table>
                </div>
                <!-- /.card-body -->
              </div>
              <!-- /.card -->
              <!-- /.card -->
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
      </section>
  
    <!-- /.content -->
</x-backend::layouts.master>
