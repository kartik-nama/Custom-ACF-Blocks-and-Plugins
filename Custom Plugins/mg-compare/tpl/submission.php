<style>
  #mg-submission {text-align: left; border-collapse:collapse; }
  #mg-submission th, #mg-submission td {padding: 5px;}
  #mg-submission tr:nth-child(odd) { background-color: #ddd; }
</style>

<table id="mg-submission">
  <tr>
    <th>ID</th>
    <td><?php echo $submission->id; ?></td>
  </tr>
  <tr>
    <th>Lang</th>
    <td><?php echo $submission->lang; ?></td>
  </tr>
  <tr>
    <th>First name</th>
    <td><?php echo $submission->fname; ?></td>
  </tr>
  <tr>
    <th>Last name</th>
    <td><?php echo $submission->lname; ?></td>
  <tr>
    <th>Phone</th>
    <td><?php echo $submission->phone; ?></td>
  <tr>
    <th>Email</th>
    <td><?php echo $submission->email; ?></td>
  <tr>
    <th>Street</th>
    <td><?php echo $submission->street; ?></td>
  <tr>
    <th>House #</th>
    <td><?php echo $submission->house_number; ?></td>
  <tr>
    <th>Zip</th>
    <td><?php echo $submission->zipcode; ?></td>
  <tr>
    <th>City</th>
    <td><?php echo $submission->city; ?></td>
  <tr>
    <th>Comments</th>
    <td><?php echo $submission->comments; ?></td>
  <tr>
    <th>Availability</th>
    <td><?php echo $submission->availability; ?></td>
  <tr>
    <th>Banks</th>
    <td><?php echo $submission->banks; ?></td>
  <tr>
    <th>IP</th>
    <td><?php echo $submission->ip; ?></td>
  <tr>
    <th>Submitted</th>
    <td><?php echo $submission->date_submitted; ?></td>
  </tr>
  </tr>
  <?php
    $data = json_decode($submission->json);
    $step2 = (array) $data->step2;
    $step3 = (array) $data->step3;
  ?>
  <?php foreach ($step2 as $k => $v): ?>
    <tr>
      <th><?php echo $k; ?></th>
      <td><?php echo $v; ?></td>
    </tr>
  <?php endforeach; ?>
  <?php foreach ($step3 as $k => $v): ?>
    <tr>
      <th><?php echo $k; ?></th>
      <td><?php echo $v; ?></td>
    </tr>
  <?php endforeach; ?>