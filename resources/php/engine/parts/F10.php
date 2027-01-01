<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F10 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
if ((($l0 === 0))) { goto B5; }
$l0 = (F11::run($l0));
if ((($l0 === 0))) { goto B4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\__storeI64($l0, 0);
$l2 = $l1 & 4294967280;
if (($l1 & 2)) { goto B17; }
$l1 = (namespace\__loadI32((($l0 + 4294967292) & 0xFFFFFFFF)));
$l0 = ($l0 - $l1) & 0xFFFFFFFF;
F7::run($l0, $l1);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
B17:
$l1 = ($l2 + $l0) & 0xFFFFFFFF;
$t6 = namespace\__loadI32(0 + 1293124);
if ((($l1 >= $t6))) { goto B26; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($l3 & 1)) { goto B26; }
$l3 = $l3 & 4294967280;
F7::run($l1, $l3);
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
B26:
F8::run($l0, $l2);
B5:
return;
B4:
F12::run(1097748);
namespace\__trap();
}
}
