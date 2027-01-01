<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1134 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F160::run(($l2 + 16) & 0xFFFFFFFF, $l0, $l1);
do {
$t0 = __loadI64($l2 + 24);
$l3 = __add64($l1, $t0);
$t1 = __ltu64($l3, $l1);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 16);
$l1 = $t2;
$t3 = __loadI64($l0 + 8);
$l4 = (($l1 < -6917529027641081856)) ? ((__shru64($l1, 56)) & 31) : $t3;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l3;
$t4 = !__ltu64($l1, $l4);
if ($t4) { break 2; }
F160::run($l2, $l0, $l1);
$t5 = __loadI32($l2);
$l5 = $t5;
$t6 = F80::run($l5);
$l6 = $t6;
do {
$t7 = (($l5 & 4294967280) === 65024);
if ($t7) { break 1; }
$t8 = $l6 & 1;
if ($t8) { break 1; }
$t9 = (($l5 & 4294967294) !== 8204);
if ($t9) { break 3; }
} while (false);
$t10 = __loadI64($l2 + 8);
$l3 = __add64($l1, $t10);
$t11 = !__ltu64($l3, $l1);
if ($t11) { continue 1; }
break;
}
F45::run(478307772, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
$s0 = $l1;
return $s0;
} while (false);
F45::run(478307772, 5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
