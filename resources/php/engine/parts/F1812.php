<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1812 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$l5 = (int)(($l4 < -6917529027641081856));
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F98::run($l0, ($l5) ? $l1 : $t0, ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t2);
F726::run($l0, $l2);
F99::run($l0, 32);
F1813::run($l0, $l3);
}
}
