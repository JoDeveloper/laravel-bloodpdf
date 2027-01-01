<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1265 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
$l0 = ($l0 + 16) & 0xFFFFFFFF;
$l4 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$t1 = __loadF64((($l0 + 4294967288) & 0xFFFFFFFF));
$l5 = $t1;
$t2 = __loadF64((($l0 + 8) & 0xFFFFFFFF));
$l6 = $l5 + $t2;
$t3 = __loadF64($l0);
$l4 = (($t3 > (0.0))) ? ((($l5 < $l3)) ? ((($l6 > $l2)) ? ((($l4 == $l2)) ? $l6 : ((($l6 < $l4)) ? $l6 : $l4)) : $l4) : $l4) : $l4;
$l1 = __add64($l1, -1);
$l0 = ($l0 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l4;
}
}
