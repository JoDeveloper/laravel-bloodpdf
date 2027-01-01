<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1704 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = __loadI64($l0 + 16);
$l2 = $t0;
$t1 = __loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$l5 = __sub64($l4, $l1);
$t2 = __ltu64($l4, $l5);
if ($t2) { break 1; }
$t3 = __loadI32($l0);
$l0 = ((((($l4 & 0xFFFFFFFF)) + (($l3) ? $l0 : $t3)) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t4 = ($l5 === $l2);
if ($t4) { break 1; }
do {
$t5 = __loadI328U($l0);
$l3 = ($t5 + 4294967287) & 0xFFFFFFFF;
$t6 = ($l3 > 23);
if ($t6) { break 1; }
$t7 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t7) { break 3; }
} while (false);
$l1 = __sub64($l4, $l2);
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l2 = __add64($l2, 1);
continue 1;
}
} while (false);
F45::run(508216544, 2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
