<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1189 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
if (($addr = $l0 + 3616) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l2 === 4294967295))) { goto B4; }
if (((F1797::run(($l0 + 2784) & 0xFFFFFFFF, $l1)) & 1)) { goto B3; }
B4:
$l2 = (namespace\__loadI32($l0 + 3620));
if ((($l2 === 4294967295))) { goto B14; }
if (((F1797::run(($l0 + 2880) & 0xFFFFFFFF, $l1)) & 1)) { goto B3; }
B14:
$l2 = (F144::run(($l0 + 2000) & 0xFFFFFFFF, $l1));
$l3 = ($l0 + 2784) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l0 + 2880) & 0xFFFFFFFF, $l3, 96);
namespace\__storeI32($l0 + 3620, (namespace\__loadI32($l0 + 3616)));
namespace\__copy($__bloodpdfEngineM, $l3, $l1, 96);
namespace\__storeI32($l0 + 3616, $l2);
B3:
return $l2;
}
}
