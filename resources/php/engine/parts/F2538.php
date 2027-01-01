<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2538 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = __loadI64($l0 + 16);
$l3 = $t0;
$t1 = __loadI64($l0 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$l5 = (__ltu64($l1, $l3)) ? $l3 : $l1;
$l3 = (__ltu64($l1, $l2)) ? $l2 : $l1;
$t2 = __loadI32($l0);
$l0 = ((($l4) ? $l0 : $t2) + (($l1 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l3 === $l1);
if ($t3) { break 2; }
$t4 = ($l5 === $l1);
if ($t4) { break 3; }
$l1 = __add64($l1, 1);
$t5 = __loadI328U($l0);
$l4 = $t5;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t6 = (((($l4 + 4294967231) & 0xFFFFFFFF) & 255) > 25);
if ($t6) { continue 1; }
break;
}
$l3 = __add64($l1, -1);
} while (false);
$s0 = (int)(!__ltu64($l3, $l2));
return $s0;
} while (false);
F48::run(1460778531, 9);
throw new \RuntimeException('wasm trap: unreachable');
}
}
