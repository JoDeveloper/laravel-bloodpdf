<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F21 {
public static function run($l0) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = __loadI32($l0);
$t1 = __loadI32($l0 + 4);
F9::run($t0, $t1, 1, 1);
$t2 = __loadI32($l0 + 16);
$l1 = $t2;
do {
$t3 = __loadI32($l0 + 20);
$l2 = $t3;
$t4 = ($l2 === 0);
if ($t4) { break 1; }
$l3 = $l1;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t5 = __loadI32($l3);
$t6 = __loadI32((($l3 + 4) & 0xFFFFFFFF));
F9::run($t5, $t6, 2, 2);
F136::run(($l3 + 12) & 0xFFFFFFFF);
$l3 = ($l3 + 36) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t7 = $l2;
if ($t7) { continue 1; }
break;
}
} while (false);
$t8 = __loadI32($l0 + 12);
F9::run($t8, $l1, 4, 36);
}
}
