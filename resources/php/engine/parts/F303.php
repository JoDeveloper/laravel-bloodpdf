<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F303 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = __loadI64($l0 + 16);
$l1 = $t0;
$t1 = __loadI64($l0 + 8);
$l2 = (int)(($l1 < -6917529027641081856));
$l1 = ($l2) ? ((__shru64($l1, 56)) & 31) : $t1;
$t2 = __loadI32($l0);
$l0 = ($l2) ? $l0 : $t2;
$l3 = -3750763034362895579;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l1 === 0);
if ($t3) { break 2; }
$l1 = __add64($l1, -1);
$t4 = __loadI648U($l0);
$l3 = __mul64(($l3 ^ $t4), 1099511628211);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l3;
}
}
