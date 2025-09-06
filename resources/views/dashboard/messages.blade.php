
@include('dashboard.layout.navbar')






<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">name</th>
      <th scope="col">email</th>
      <th scope="col">subject</th>
      <th scope="col">message</th>
      <th>  status </th>
      <th>  Delete </th>
    </tr>
  </thead>
  <tbody>

  @foreach ($messages as $key => $value )

    <tr>
      <td scope="col">{{++$key}}</td>
      <td scope="col">{{$value->name}}</td>
      <td scope="col">{{$value->email}}</td>
      <td scope="col">{{$value->subject}}</td>
      <td scope="col"> @include("dashboard.model") </td>

      <td>

        @if ($value->status == 1)

        read
        @endif

        UnRead

      </td>

      <td>
        <a href="btn btn-danger"> Delete </a>
      </td>
    </tr>

  @endforeach




  </tbody>
</table>


</div>
