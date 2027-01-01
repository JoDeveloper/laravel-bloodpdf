<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1755 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
$l2 = \unpack('q', \pack('e', $l0))[1];
$l3 = $l2 & 9223372036854775807;
$t0 = !__ltu64((__add64($l3, -4649438849678704640)), -285450810756694016);
if ($t0) { break 1; }
$t1 = F2763::run($l0, $l2, $l3);
$l0 = $t1;
break 2;
} while (false);
F2764::run($l1, $l0);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l0 = $t2 * (\unpack('e', \pack('q', (__add64((($t3 << (46 & 63)) & -4503599627370496), 4607182418800017408))))[1]);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}
}
