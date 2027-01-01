<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1569 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
F64::run(($l0 + 48) & 0xFFFFFFFF);
F64::run(($l0 + 80) & 0xFFFFFFFF);
F2813::run(($l0 + 112) & 0xFFFFFFFF);
if (($addr = $l0 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 144) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F344::run($t0, $t1, $t2);
F64::run(($l0 + 160) & 0xFFFFFFFF);
F64::run(($l0 + 184) & 0xFFFFFFFF);
F64::run(($l0 + 208) & 0xFFFFFFFF);
F64::run(($l0 + 232) & 0xFFFFFFFF);
F64::run(($l0 + 256) & 0xFFFFFFFF);
F64::run(($l0 + 280) & 0xFFFFFFFF);
F64::run(($l0 + 304) & 0xFFFFFFFF);
F64::run(($l0 + 328) & 0xFFFFFFFF);
F64::run(($l0 + 352) & 0xFFFFFFFF);
F64::run(($l0 + 376) & 0xFFFFFFFF);
}
}
