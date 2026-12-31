<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F13 {
public static function run($l0, $l1) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
$l2 = 0;
do {
$t0 = __loadI32($l1);
$l2 = $t0;
$t1 = ($l2 === 0);
if ($t1) { break 1; }
global $__bloodpdfWoff2T;
($__bloodpdfWoff2T[$l2])($l0);
} while (false);
do {
$t2 = __loadI32($l1 + 4);
$l2 = $t2;
$t3 = ($l2 === 0);
if ($t3) { break 1; }
$t4 = __loadI32($l1 + 8);
F24::run($l0, $l2, $t4);
} while (false);
}
}
