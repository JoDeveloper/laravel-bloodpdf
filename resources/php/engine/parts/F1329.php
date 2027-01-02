<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1329 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = ($l0 + 1256) & 0xFFFFFFFF;
$l5 = ($l0 + 1232) & 0xFFFFFFFF;
$l6 = (($l1 & 65535) << (32 & 63)) | $l2;
$l7 = (namespace\__loadI32($l0 + 1256));
$l8 = (namespace\__loadI64($l0 + 1264));
$l9 = (namespace\__loadI32($l0 + 1232));
$l10 = (namespace\__loadI64($l0 + 1240));
$l11 = 0;
$l12 = 0;
$l13 = $l3 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l11))) { goto B18; }
if ((((namespace\__loadI64($l9)) !== $l6))) { goto B24; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B17; }
if ((((namespace\__loadI3216U($l7)) === $l13))) { goto B23; }
B24:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
continue 1;
B23:
break;
}
$t10 = namespace\__loadI64($l0 + 1288);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B16; }
$s0 = (namespace\__loadI3216U((((namespace\__loadI32($l0 + 1280)) + (($l12 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
return $s0;
B18:
$l9 = (F1331::run($l0, $l1, $l3, $l2));
namespace\__storeI64((namespace\f69($l5, 8, 4155938735)), $l6);
namespace\__storeI3216((namespace\f69($l4, 2, 4155938735)), $l3);
namespace\__storeI3216((namespace\f69(($l0 + 1280) & 0xFFFFFFFF, 2, 4155938735)), $l9);
$s0 = $l9;
return $s0;
B17:
namespace\f48(2077969367, 23);
namespace\__trap();
B16:
namespace\f48(2077969367, 29);
namespace\__trap();
}
}
