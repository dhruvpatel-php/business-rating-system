<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.raty.js"></script>


<button class="btn btn-success mb-3" id="addBusiness">Add Business</button>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Address</th>
      <th>Phone</th>
      <th>Email</th>
      <th>Rating</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody id="businessData"></tbody>
</table>


<div class="modal fade" id="businessModal">
  <div class="modal-dialog">
    <form id="businessForm" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Business</h5>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="business_id">
        <input name="name" class="form-control mb-2" placeholder="Name" required>
        <input name="address" class="form-control mb-2" placeholder="Address" required>
        <input name="phone" class="form-control mb-2" placeholder="Phone">
        <input name="email" class="form-control" placeholder="Email">
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="ratingModal">
  <div class="modal-dialog">
    <form id="ratingForm" class="modal-content">

      <div class="modal-header">
        <h5>Rate Business</h5>
      </div>

      <div class="modal-body">
        <input type="hidden" name="business_id" id="rating_business_id">

        <input class="form-control mb-2" name="name" placeholder="Name" required>
        <input class="form-control mb-2" name="email" placeholder="Email">
        <input class="form-control mb-2" name="phone" placeholder="Phone">

        <div id="ratingStars"></div>
        <input type="hidden" name="rating" id="ratingValue">
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary">Submit</button>
      </div>

    </form>
  </div>
</div>

<script>
$(document).ready(function(){

  function loadBusinesses(){
    $.get('ajax/fetch_businesses.php', function(res){
      let data = JSON.parse(res);
      let html = '';

      $.each(data, function(i, b){
        html += `
        <tr id="row_${b.id}">
          <td>${b.id}</td>
          <td>${b.name}</td>
          <td>${b.address}</td>
          <td>${b.phone}</td>
          <td>${b.email}</td>
          <td>
            <div class="raty" data-score="${b.avg_rating}"></div>
          </td>
          <td>
          <button class="btn btn-sm btn-warning edit" data-id="${b.id}">Edit</button>
            <button class="btn btn-sm btn-info rate" data-id="${b.id}">Rate</button>
            <button class="btn btn-sm btn-danger delete" data-id="${b.id}">Delete</button>
          </td>
        </tr>`;
      });

      $('#businessData').html(html);

      $('.raty').raty({
        readOnly: true,
        half: true,
        score: function(){
          return $(this).data('score');
        }
      });
    });
  }

  loadBusinesses();

    $('#addBusiness').click(function(){
    $('#businessForm')[0].reset();
    $('#business_id').val('');
    $('#businessModal').modal('show');
  });


    $('#businessForm').submit(function(e){
    e.preventDefault();

    $.post('ajax/save_business.php', $(this).serialize(), function(){
      $('#businessModal').modal('hide');
      loadBusinesses();
    });
  });

    $(document).on('click','.delete',function(){
    if(confirm('Delete business?')){
      $.post('ajax/delete_business.php',{
        id: $(this).data('id')
      },function(){
        loadBusinesses();
      });
    }
  });

    $('#ratingStars').raty({
    half: true,
    click: function(score){
      $('#ratingValue').val(score);
    }
  });

  $(document).on('click', '.edit', function(){

  let id = $(this).data('id');

  $.getJSON('ajax/get_business.php', {id:id}, function(data){

    $('#business_id').val(data.id);
    $('input[name="name"]').val(data.name);
    $('input[name="address"]').val(data.address);
    $('input[name="phone"]').val(data.phone);
    $('input[name="email"]').val(data.email);

    $('#businessModal').modal('show');
  });

});


  $(document).on('click','.rate',function(){
    $('#rating_business_id').val($(this).data('id'));
    $('#ratingForm')[0].reset();
    $('#ratingModal').modal('show');
  });

    $('#ratingForm').submit(function(e){
    e.preventDefault();

    $.post('ajax/save_rating.php', $(this).serialize(), function(){
      $('#ratingModal').modal('hide');
      loadBusinesses();
    });
  });

});
</script>

