<x-backend::layouts.master>
    <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1>Product Add</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active">Project Add</li>
              </ol>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>
      
      <!-- Main content -->
      <section class="content">
        <form method="post" action="{{route('admin.product.store')}}" enctype="multipart/form-data">
            @csrf
        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Add Product</h3>
  
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <div class="card-body">
                <div class="form-group">
                  <label for="inputName">Title</label>
                  <input type="text" id="inputName" name="title" class="form-control">
                </div>
                <div class="form-group">
                  <label for="image">Image</label>
                   <input type="file" name="image" id="image">
                </div>
				<div class="form-group">
					<label for="description">Description</label>
					<textarea name="description" id="description" cols="50" rows="5"></textarea>
				</div>
				<div class="form-group">
                    <label for="status">Category</label>
					<select name="category_id" id='category_id'>
						@foreach ($category as $val )
							<option value="{{$val['id']}}">{{$val['name']}}</option>						
						@endforeach
                    </select>                   
                  </div>
              </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id='status'>
                        <option value="1">Active</option>
                        <option value="2">Inactive</option>
                    </select>                   
                  </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>        
        </div>
        <div class="row">
          <div class="col-12">
              <input type="submit" value="Submit" class="btn btn-success float-right">
            <a href="#" class="btn btn-secondary">Cancel</a>
          </div>
        </div>
    </form>
      </section>
</x-backend::layouts.master>