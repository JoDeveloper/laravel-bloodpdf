<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2596 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l4 = __sub64($l1, $l2);
$l4 = (__ltu64($l1, $l4)) ? 0 : $l4;
$l1 = __sub64($l3, $l2);
$l0 = ($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = (((int)(($l1 === 0))) === 0);
if ($t0) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t1 = ($l4 === 0);
if ($t1) { break 2; }
$l1 = __add64($l1, -1);
$l4 = __add64($l4, -1);
$t2 = __loadI328U($l0);
$l5 = $t2;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t3 = __loadI328U((($l5 + 1249340) & 0xFFFFFFFF));
$t4 = ($t3 < 16);
if ($t4) { continue 1; }
break;
}
$s0 = 2;
return $s0;
} while (false);
F48::run(211057489, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
