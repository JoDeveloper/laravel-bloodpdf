<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F69 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
do {
$t0 = ($l2 === 4294967295);
if ($t0) { break 1; }
$t1 = __loadI32($l1 + 16);
global $__bloodpdfWoff2T;
$t2 = ($__bloodpdfWoff2T[$t1])($l0, $l2);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$s0 = 1;
return $s0;
} while (false);
do {
$t4 = $l3;
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t5 = __loadI32($l1 + 12);
global $__bloodpdfWoff2T;
$t6 = ($__bloodpdfWoff2T[$t5])($l0, $l3, 0);
return $t6;
}
}
