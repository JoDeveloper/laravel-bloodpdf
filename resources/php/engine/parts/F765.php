<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F765 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 40;
do {
do {
$t0 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l2 = $t0;
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l2 === 0);
if ($t2) { break 3; }
$t3 = __loadI32($l0 + 32);
$l4 = ($t3 + $l1) & 0xFFFFFFFF;
$t4 = __loadF64((($l4 + 4294967280) & 0xFFFFFFFF));
$t5 = __loadF64($l0 + 24);
$t6 = ($t4 > ($t5 + (1.0)));
if ($t6) { break 2; }
$l2 = __add64($l2, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$t7 = __loadI64($l4);
$l3 = ((int)(($t7 !== 0))) | $l3;
continue 1;
}
} while (false);
$l3 = 0;
} while (false);
return $l3;
}
}
