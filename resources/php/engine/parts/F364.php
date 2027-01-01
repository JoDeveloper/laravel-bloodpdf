<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F364 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = F356::run($t0);
$l6 = $t1;
F248::run($l5, $l1, $l2, $l3, $l4);
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l7 = $t2;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 8, (\ceil((((__fdiv($t3, $l6)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
__storeF64($l0, (\ceil((((__fdiv($l7, $l6)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75));
$__bloodpdfEngineG0 = ($l5 + 16) & 0xFFFFFFFF;
}
}
