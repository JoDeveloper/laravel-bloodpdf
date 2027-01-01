<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2097 {
public static function run($l0) {
$l1 = 1;
$l2 = ($l0 + 4294967248) & 0xFFFFFFFF;
if (((($l2 & 255) < 10))) { goto B1; }
if (((((($l0 + 4294967199) & 0xFFFFFFFF) & 255) < 6))) { goto B5; }
$t2 = ($l0 + 4294967241) & 0xFFFFFFFF;
$l0 = (int)((((($l0 + 4294967231) & 0xFFFFFFFF) & 255) < 6));
$l2 = ($l0) ? $t2 : 0;
$l1 = $l0;
goto B1;
B5:
$l2 = ($l0 + 4294967209) & 0xFFFFFFFF;
B1:
return (($l2 & 255) << (8 & 63)) | $l1;
}
}
