<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2268 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l5 = ($l0 + 688) & 0xFFFFFFFF;
if (($addr = $l0 + 832) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F2267::run($l5, $t0, ($l0 + 712) & 0xFFFFFFFF, $l1);
$l0 = $l4 & 1;
F98::run($l5, ($l0) ? 1092302 : 1092335, ($l0) ? 32 : 11);
F726::run($l5, $l3);
F98::run($l5, 1094050, 11);
F212::run($l5, $l2, $l3);
F98::run($l5, 1094075, 18);
}
}
