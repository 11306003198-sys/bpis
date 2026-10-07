<?php
$status = 'Approved';

// if ($status === 'Approved') {
//     echo 'Your correction has beem approved.';
// } elseif ($status === 'Rejected') {
//     echo "See the officer's comment.";
// } elseif ($status === 'Submitted'  || $status === 'Under review') {
//     echo 'You request is being proccessed';
// } else {
//     echo 'Unknown status';
// }



$label = match ($status){
    'Submitted' => 'Waiting for officer',
    'Under review' => 'officer is checking',
    'Approved' => 'Correction approved',
    'Rejected' => 'Correction rejected',
    default => 'Unknow status',
};
echo $label;


?>