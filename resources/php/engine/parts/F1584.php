<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1584 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0 + 192) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F560::run($t0, $t1, $t2);
namespace\f1944(($l0 + 216) & 0xFFFFFFFF);
if (($addr = $l0 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
F351::run($t3, $t4, $t5);
namespace\f64(($l0 + 264) & 0xFFFFFFFF);
namespace\f64(($l0 + 288) & 0xFFFFFFFF);
namespace\f64(($l0 + 360) & 0xFFFFFFFF);
namespace\f64(($l0 + 384) & 0xFFFFFFFF);
namespace\f64(($l0 + 408) & 0xFFFFFFFF);
namespace\f64(($l0 + 432) & 0xFFFFFFFF);
F2821::run(($l0 + 456) & 0xFFFFFFFF);
if (($addr = $l0 + 496) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) { goto B23; }
namespace\f85((namespace\__loadI6432U($l0 + 480)));
B23:
F761::run($l0);
F2827::run(($l0 + 504) & 0xFFFFFFFF);
namespace\f1944(($l0 + 528) & 0xFFFFFFFF);
}
}
