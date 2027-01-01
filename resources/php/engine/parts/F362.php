<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F362 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l4 + 176) & 0xFFFFFFFF;
$l6 = ($l4 + 144) & 0xFFFFFFFF;
$l7 = 12.0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l0 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l8))) { goto B20; }
namespace\f65(($l4 + 48) & 0xFFFFFFFF, $l9);
$l10 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 88, $l10);
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l4 + 48)));
F884::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l4 + 40));
$l12 = (namespace\__loadI64($l4 + 32));
$l13 = (namespace\__loadI32($l4 + 28));
$l14 = (namespace\__loadI32($l4 + 24));
if ((($l10 < 1))) { goto B43; }
namespace\f64(($l4 + 72) & 0xFFFFFFFF);
B43:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
namespace\__storeI32($l4 + 204, $l13);
namespace\__storeI32($l4 + 200, $l14);
namespace\__storeI64($l4 + 216, $l11);
namespace\__storeI64($l4 + 208, $l12);
$l13 = 0;
$l15 = (int)(($l11 < -6917529027641081856));
$l12 = namespace\__add64((($l15) ? (((($l11 >> 56) & 255)) & 31) : $l12), -4);
if ((((1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B54; }
$t10 = ($l12 & 0xFFFFFFFF);
if ($t10 === 0) { goto B59; } elseif ($t10 === 1) { goto B60; } else { goto B59; }
B60:
if (((namespace\f21(($l15) ? (($l4 + 200) & 0xFFFFFFFF) : $l14, 1050886, 5)))) { goto B54; }
if ((($l11 < 1))) { goto B21; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
goto B21;
B59:
$l13 = (int)(((namespace\__loadI32((($l15) ? (($l4 + 200) & 0xFFFFFFFF) : $l14))) === 1819112552));
B54:
if ((($l11 < 1))) { goto B75; }
namespace\f64(($l4 + 200) & 0xFFFFFFFF);
B75:
$l9 = ($l9 + 104) & 0xFFFFFFFF;
if ((($l13 === 0))) { continue 1; }
break;
}
$l9 = ($l9 + 4294967192) & 0xFFFFFFFF;
B21:
$l10 = (namespace\__loadI64($l9 + 32));
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l7 * (0.5);
$l13 = namespace\__mul32((($l11 & 0xFFFFFFFF)), 56);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l11))) { continue 3; }
$l14 = ((namespace\__loadI32($l9 + 24)) + $l13) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64((($l14 + 16) & 0xFFFFFFFF)));
$t21 = namespace\__loadI64((($l14 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l12 < -6917529027641081856));
if ((((($l15) ? (((($l12 >> 56) & 255)) & 31) : $t21) !== 9))) { goto B99; }
$t23 = namespace\__loadI32($l14);
if (((namespace\f21(($l15) ? $l14 : $t23, 1057286, 9)))) { goto B99; }
namespace\__storeI64($l6, 0);
namespace\__storeI64($l6 + 8, 0);
namespace\__storeI64($l5, 0);
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI328($l5 + 16, 0);
namespace\__storeF64($l4 + 136, $l16);
namespace\__storeI64($l4 + 128, 4622945017495814144);
namespace\__storeF64($l4 + 120, $l3);
namespace\__storeF64($l4 + 112, $l2);
namespace\__storeF64($l4 + 104, $l7);
namespace\__storeF64($l4 + 96, $l7);
namespace\__storeI64($l4 + 168, 4624971637328130867);
namespace\__storeI64($l4 + 160, 4624971637328130867);
F1025::run(($l4 + 8) & 0xFFFFFFFF, ($l14 + 24) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 8)) === 1))) { goto B98; }
B99:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l13 = ($l13 + 56) & 0xFFFFFFFF;
continue 1;
B98:
break;
}
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$t28 = namespace\__loadI64($l4 + 16);
$l7 = \unpack('e', \pack('q', $t28))[1];
continue 1;
}
B20:
break;
}
$__bloodpdfEngineG0 = ($l4 + 224) & 0xFFFFFFFF;
return $l7;
}
}
