<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2061 {
public static function run($l0) {
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
$l2 = ($l0 + 4294967248) & 0xFFFFFFFF;
$t0 = (($l2 & 255) < 10);
if ($t0) { break 1; }
do {
$t1 = (((($l0 + 4294967199) & 0xFFFFFFFF) & 255) < 6);
if ($t1) { break 1; }
$t2 = ($l0 + 4294967241) & 0xFFFFFFFF;
$l0 = (int)((((($l0 + 4294967231) & 0xFFFFFFFF) & 255) < 6));
$l2 = ($l0) ? $t2 : 0;
$l1 = $l0;
break 2;
} while (false);
$l2 = ($l0 + 4294967209) & 0xFFFFFFFF;
} while (false);
return (($l2 & 255) << (8 & 63)) | $l1;
}
}
