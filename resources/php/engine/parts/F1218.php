<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1218 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = namespace\__loadI64($l1 + 736);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B13; }
$l8 = ((namespace\__loadI32($l1 + 728)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l7 + 256) & 0xFFFFFFFF, $l8, $l4);
F144::run(($l7 + 224) & 0xFFFFFFFF, $l8);
F551::run(($l7 + 192) & 0xFFFFFFFF, $l8, $l4);
namespace\f552(($l7 + 24) & 0xFFFFFFFF, ($l8 + 1448) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 24)) !== 1))) { goto B25; }
$t5 = namespace\__loadI328U((($l8 + 3037) & 0xFFFFFFFF));
$t6 = namespace\__loadI64($l7 + 32);
$l9 = (namespace\__loadF64($l7 + 264));
$l10 = (namespace\__loadF64($l7 + 280));
$l11 = (namespace\__loadF64($l7 + 232));
$l12 = (namespace\__loadF64($l7 + 248));
$l13 = (F553::run($t5, \unpack('e', \pack('q', $t6))[1], $l9, $l10, $l11, $l12));
goto B24;
B25:
$l13 = 0.0;
if (((($l6 & 1) === 0))) { goto B23; }
$l13 = 0.0;
$l10 = (namespace\__loadF64($l7 + 280));
$l9 = (namespace\__loadF64($l7 + 264));
$l12 = (namespace\__loadF64($l7 + 248));
$l11 = (namespace\__loadF64($l7 + 232));
$t17 = namespace\__loadF64($l7 + 216);
$t18 = namespace\__loadF64($l7 + 200);
$l14 = ((((($l4 - $l10) - $l9) - $l12) - $l11) - $t17) - $t18;
if (((((int)(($l14 >= (0.0)))) === 0))) { goto B24; }
$l13 = 0.0;
if ((($l14 == (0.0)))) { goto B24; }
$l13 = $l14;
B24:
$l13 = (F554::run($l8, $l13, $l4, $l9, $l10, $l11, $l12));
B23:
namespace\f552(($l7 + 8) & 0xFFFFFFFF, ($l8 + 1472) & 0xFFFFFFFF, $l5);
if ((((namespace\__loadI64($l7 + 8)) !== 1))) { goto B71; }
$t24 = namespace\__loadI328U((($l8 + 3037) & 0xFFFFFFFF));
$t25 = namespace\__loadI64($l7 + 16);
$l4 = (namespace\__loadF64($l7 + 256));
$l9 = (namespace\__loadF64($l7 + 272));
$l10 = (namespace\__loadF64($l7 + 224));
$l11 = (namespace\__loadF64($l7 + 240));
$l12 = (F1191::run($t24, \unpack('e', \pack('q', $t25))[1], $l4, $l9, $l10, $l11));
goto B70;
B71:
$l12 = 0.0;
$l4 = (namespace\__loadF64($l7 + 256));
if (((((int)(($l13 > (0.0)))) === 0))) { goto B93; }
if ((((namespace\__loadF64($l8 + 2928)) > (0.001)))) { goto B92; }
B93:
$l11 = (namespace\__loadF64($l7 + 240));
$l10 = (namespace\__loadF64($l7 + 224));
$l9 = (namespace\__loadF64($l7 + 272));
goto B69;
B92:
$l12 = (F1546::run($l8, $l13, ($l7 + 256) & 0xFFFFFFFF, ($l7 + 224) & 0xFFFFFFFF));
$l11 = (namespace\__loadF64($l7 + 240));
$l10 = (namespace\__loadF64($l7 + 224));
$l9 = (namespace\__loadF64($l7 + 272));
B70:
$l12 = (F1124::run($l8, $l12, $l5, $l4, $l9, $l10, $l11));
B69:
namespace\__storeI64($l7 + 128, (namespace\__loadI64($l7 + 256)));
namespace\__storeI64($l7 + 136, (namespace\__loadI64($l7 + 264)));
namespace\__storeI64($l7 + 144, (namespace\__loadI64($l7 + 272)));
namespace\__storeI64($l7 + 152, (namespace\__loadI64($l7 + 280)));
namespace\__storeI64($l7 + 160, (namespace\__loadI64($l7 + 224)));
namespace\__storeI64($l7 + 168, (namespace\__loadI64($l7 + 232)));
namespace\__storeI64($l7 + 176, (namespace\__loadI64($l7 + 240)));
namespace\__storeI64($l7 + 184, (namespace\__loadI64($l7 + 248)));
$l5 = (namespace\__loadF64($l7 + 232));
$l14 = (namespace\__loadF64($l7 + 248));
$l15 = (namespace\__loadF64($l7 + 264));
$l16 = (namespace\__loadF64($l7 + 280));
namespace\__storeI64($l7 + 120, (namespace\__loadI64($l7 + 216)));
namespace\__storeI64($l7 + 112, (namespace\__loadI64($l7 + 208)));
namespace\__storeI64($l7 + 104, (namespace\__loadI64($l7 + 200)));
namespace\__storeI64($l7 + 96, (namespace\__loadI64($l7 + 192)));
$l8 = (F145::run(($l1 + 3024) & 0xFFFFFFFF, ($l7 + 96) & 0xFFFFFFFF));
namespace\__storeI64($l7 + 72, 0);
namespace\__storeI64($l7 + 64, 0);
namespace\__storeF64($l7 + 88, ((($l12 + $l4) + $l9) + $l10) + $l11);
namespace\__storeF64($l7 + 80, $l5 + ($l14 + ($l15 + ($l13 + $l16))));
namespace\__storeI64($l7 + 40, 0);
namespace\__storeI64($l7 + 48, 0);
namespace\__storeI64($l7 + 56, 0);
F146::run($l0, ($l6 & 1) ? 0 : 2, ($l7 + 64) & 0xFFFFFFFF, $l3, $l8, 0, 0, ($l7 + 40) & 0xFFFFFFFF);
F962::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l7 + 288) & 0xFFFFFFFF;
return;
B13:
namespace\f48(939933614, 1);
namespace\__trap();
}
}
