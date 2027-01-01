<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2974 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F571::run($l0);
F2808::run(($l0 + 160) & 0xFFFFFFFF);
F2813::run(($l0 + 184) & 0xFFFFFFFF);
F2813::run(($l0 + 208) & 0xFFFFFFFF);
F2813::run(($l0 + 232) & 0xFFFFFFFF);
F3199::run(($l0 + 256) & 0xFFFFFFFF);
F3199::run(($l0 + 280) & 0xFFFFFFFF);
F2810::run(($l0 + 304) & 0xFFFFFFFF);
if (($addr = $l0 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F600::run($t0, $t1, $t2);
if (($addr = $l0 + 352) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 360) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 368) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F600::run($t3, $t4, $t5);
}
}
