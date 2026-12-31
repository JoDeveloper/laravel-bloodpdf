<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F22 {
public static function run($l0) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = __loadI32($l0 + 4);
$l1 = $t0;
do {
$t1 = __loadI32($l0 + 8);
$l2 = $t1;
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$l3 = $l1;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
$t3 = __loadI32($l3);
$t4 = __loadI32((($l3 + 4) & 0xFFFFFFFF));
F9::run($t3, $t4, 2, 2);
$l3 = ($l3 + 32) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t5 = $l2;
if ($t5) { continue 1; }
break;
}
} while (false);
$t6 = __loadI32($l0);
F9::run($t6, $l1, 4, 32);
}
}
