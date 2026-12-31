<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F82 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
do {
$t0 = __loadI32($l0);
$t1 = ($t0 === 4294967295);
if ($t1) { break 1; }
$t2 = __loadI32($l1);
$t3 = __loadI32($l0 + 4);
$t4 = __loadI32($l0 + 8);
$t5 = __loadI32($l1 + 4);
$t6 = __loadI32($t5 + 12);
global $__bloodpdfWoff2T;
$t7 = ($__bloodpdfWoff2T[$t6])($t2, $t3, $t4);
$s0 = $t7;
return $s0;
} while (false);
$t8 = __loadI32($l1);
$t9 = __loadI32($l1 + 4);
$t10 = __loadI32($l0 + 12);
$t11 = __loadI32($t10);
$l0 = $t11;
$t12 = __loadI32($l0);
$t13 = __loadI32($l0 + 4);
$t14 = F68::run($t8, $t9, $t12, $t13);
return $t14;
}
}
