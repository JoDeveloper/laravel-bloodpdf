<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F786 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = __loadI64($l1 + 16);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$l2 = (__ltu64($l4, 32)) ? $l4 : 32;
$l4 = $l4 ^ $l0;
$t2 = __loadI32($l1);
$l1 = ($l3) ? $l1 : $t2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = __mul64($l4, 1099511628211);
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$l2 = __add64($l2, -1);
$t4 = __loadI648U($l1);
$l4 = $l4 ^ $t4;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return $l4;
}
}
