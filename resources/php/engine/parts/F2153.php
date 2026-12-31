<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2153 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
do {
$t0 = ($l2 === $l1);
if ($t0) { break 1; }
$l3 = __sub64($l3, $l2);
$t1 = __ltu64($l3, 256);
if ($t1) { break 1; }
$l1 = __sub64($l2, $l1);
$t2 = __loadI64($l0 + 8);
$l2 = $t2;
do {
do {
$t3 = !__ltu64($l3, 4503599627370496);
if ($t3) { break 1; }
$l2 = __divu64((__mul64($l2, $l3)), $l1);
break 2;
} while (false);
do {
$t4 = (((int)(($l2 === 0))) === 0);
if ($t4) { break 1; }
F39::run(1455049326, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = __add64((__divu64($l1, $l2)), 1);
$t5 = ($l2 === 0);
if ($t5) { break 3; }
$l2 = __divu64($l3, $l2);
} while (false);
$l3 = __shru64(((__ltu64($l3, 1048607)) ? $l3 : 1048607), 5);
$l2 = __add64((__add64($l2, (__shru64($l2, 4)))), 8);
$l2 = (__ltu64($l3, $l2)) ? $l3 : $l2;
$t6 = __ltu64($l2, 5);
if ($t6) { break 1; }
F1845::run($l0, $l2);
} while (false);
return;
} while (false);
F39::run(1455049326, 29);
throw new \RuntimeException('wasm trap: unreachable');
}
}
