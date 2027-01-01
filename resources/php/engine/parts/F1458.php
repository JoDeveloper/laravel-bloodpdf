<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1458 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l9 = (__ltu64($l5, $l9)) ? $l5 : $l9;
$l9 = (__ltu64($l9, $l8)) ? $l8 : $l9;
$l5 = (__ltu64($l7, $l8)) ? $l8 : $l7;
$l10 = ($l8 & 0xFFFFFFFF);
$l6 = ($l6 + $l10) & 0xFFFFFFFF;
$l2 = ($l2 + $l10) & 0xFFFFFFFF;
$l11 = ($l10 << (3 & 31)) & 0xFFFFFFFF;
$l10 = ($l0 + $l11) & 0xFFFFFFFF;
$l0 = ($l4 + $l11) & 0xFFFFFFFF;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l9 === $l8);
if ($t0) { break 2; }
$t1 = ($l5 === $l8);
if ($t1) { break 3; }
do {
$t2 = __loadI328U($l6);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = !__ltu64($l8, $l3);
if ($t4) { break 5; }
$t5 = __loadI328U($l2);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = !__ltu64($l8, $l1);
if ($t7) { break 6; }
$t8 = __loadF64($l10);
$t9 = __loadF64($l0);
$l12 = $t9;
$t10 = (((int)(($t8 < $l12))) === 0);
if ($t10) { break 1; }
__storeF64($l10, $l12);
} while (false);
$l8 = __add64($l8, 1);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
F48::run(559956254, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(559956254, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(559956254, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
