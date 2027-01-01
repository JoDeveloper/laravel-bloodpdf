<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1376 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = __add64($l1, 1);
$l0 = ($l0 + 184) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = 0;
$l1 = __add64($l1, -1);
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$t1 = __loadI32($l0);
$l4 = $t1;
$l5 = ($l0 + 192) & 0xFFFFFFFF;
$l0 = $l5;
$t2 = ($l4 !== $l2);
if ($t2) { continue 1; }
break;
}
$l0 = ($l5 + 4294966920) & 0xFFFFFFFF;
$t3 = __loadI328U($l0 + 188);
$t4 = ($t3 !== 1);
if ($t4) { break 1; }
$t5 = __loadI64((($l0 + 96) & 0xFFFFFFFF));
$l3 = (int)(($t5 !== 0));
} while (false);
return $l3;
}
}
