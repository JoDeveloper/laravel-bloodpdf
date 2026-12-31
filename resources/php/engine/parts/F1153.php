<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1153 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = __add64($l3, -8);
$l5 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = !__ltu64($l5, $l3);
if ($t0) { break 2; }
$l6 = __add64($l5, 5552);
$l7 = (__ltu64($l6, $l3)) ? $l6 : $l3;
$l8 = ($l2 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = __add64($l5, 8);
$t1 = !__ltu64($l7, $l6);
if ($t1) { break 1; }
$l6 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !__ltu64($l6, $l7);
if ($t2) { break 4; }
$l6 = __add64($l6, 1);
$t3 = __loadI328U($l8);
$l0 = ($l0 + $t3) & 0xFFFFFFFF;
$l1 = ($l0 + $l1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t4 = __ltu64($l3, 8);
if ($t4) { break 5; }
$t5 = __ltu64($l4, $l5);
if ($t5) { break 5; }
$t6 = __loadI64($l8);
$l5 = $t6;
$l9 = $l5 & 71777214294589695;
$l5 = (__shru64($l5, 8)) & 71777214294589695;
$l1 = ((((((($l0 << (3 & 31)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + (((__shru64((__mul64($l9, 2251825583751170)), 48)) & 0xFFFFFFFF))) & 0xFFFFFFFF) + (((__shru64((__mul64($l5, 1970346312007681)), 48)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = ($l0 + (((__shru64((__mul64((__add64($l5, $l9)), 281479271743489)), 48)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l5 = $l6;
continue 1;
}
} while (false);
$l5 = (__ltu64($l5, $l7)) ? $l7 : $l5;
$l1 = __remu($l1, 65521);
$l0 = __remu($l0, 65521);
continue 1;
}
} while (false);
$s0 = ($l1 << (32 & 63)) | $l0;
return $s0;
} while (false);
F41::run(457413331, 37);
throw new \RuntimeException('wasm trap: unreachable');
}
}
