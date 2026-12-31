<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F637 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = __loadI328U($l1);
$t1 = ($t0 !== 5);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 32);
$l3 = $t2;
$t3 = __loadI64($l1 + 40);
$l4 = $t3;
$t4 = __loadI32($l1 + 8);
$l5 = $t4;
$t5 = __loadI64($l1 + 16);
$l6 = $t5;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l6 === $l7);
if ($t6) { break 2; }
do {
$t7 = F638::run($l2, $l5);
$t8 = (((int)((($t7 & 255) === 0))) === 0);
if ($t8) { break 1; }
$t9 = !__ltu64($l7, $l4);
if ($t9) { break 4; }
F629::run($l0, $l5, $l3);
} while (false);
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 56) & 0xFFFFFFFF;
$l7 = __add64($l7, 1);
continue 1;
}
} while (false);
return;
} while (false);
F41::run(1023555281, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
