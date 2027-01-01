<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2196 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = !__ltu64($l2, $l3);
if ($t0) { break 2; }
$l4 = __shru64($l2, 13);
$t1 = __loadI64($l1 + 32);
$t2 = !__ltu64($l4, $t1);
if ($t2) { break 3; }
$l5 = $l2 & 8191;
$l6 = __sub64(8192, $l5);
$l7 = __sub64($l3, $l2);
$l6 = (__ltu64($l6, $l7)) ? $l6 : $l7;
$t3 = __loadI32($l1 + 24);
$l8 = ($t3 + (__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t4 = __loadI64($l8 + 8);
$l4 = $t4;
$t5 = __ltu64($l4, (__add64($l6, $l5)));
if ($t5) { break 4; }
$t6 = __loadI32($l8);
F1588::run($l0, (($l4 === 0)) ? 1298624 : (($t6 + (((($l5 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l6);
$l2 = __add64($l6, $l2);
continue 1;
}
} while (false);
return;
} while (false);
F48::run(131740957, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(131740957, 22);
throw new \RuntimeException('wasm trap: unreachable');
}
}
