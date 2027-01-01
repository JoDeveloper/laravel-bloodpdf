<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3236 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F1155::run($t0, $t1, $t2);
F2813::run(($l0 + 104) & 0xFFFFFFFF);
F2813::run(($l0 + 128) & 0xFFFFFFFF);
F2813::run(($l0 + 152) & 0xFFFFFFFF);
F2810::run(($l0 + 176) & 0xFFFFFFFF);
F2938::run(($l0 + 200) & 0xFFFFFFFF);
F1941::run(($l0 + 224) & 0xFFFFFFFF);
F2807::run(($l0 + 248) & 0xFFFFFFFF);
F2939::run(($l0 + 272) & 0xFFFFFFFF);
F2939::run(($l0 + 296) & 0xFFFFFFFF);
F953::run($l0);
F2819::run(($l0 + 320) & 0xFFFFFFFF);
F2997::run(($l0 + 344) & 0xFFFFFFFF);
F2997::run(($l0 + 368) & 0xFFFFFFFF);
F64::run(($l0 + 392) & 0xFFFFFFFF);
}
}
