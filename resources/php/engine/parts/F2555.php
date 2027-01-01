<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2555 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l1 = 0;
if (((namespace\__loadI32($l0 + 600)))) { goto B15; }
$l2 = (namespace\__loadI64($l0 + 448));
if ((!((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B15; }
$l3 = (F2543::run($l0));
$l4 = (namespace\__loadI64($l0 + 280));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B29; }
$l5 = (namespace\__loadI32($l0 + 272));
$l3 = ($l5 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l3 + 26)) !== 1))) { goto B15; }
$l6 = (namespace\__loadI64($l0 + 400));
$l3 = (namespace\__loadI3216U($l3 + 24));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B28; }
$l7 = (namespace\__loadI32($l0 + 392));
$l3 = ($l7 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l3 + 16));
$t15 = namespace\__loadI64($l3 + 8);
$l9 = (int)(($l8 < -6917529027641081856));
$l8 = namespace\__add64((($l9) ? (((($l8 >> 56) & 255)) & 31) : $t15), -2);
if ((((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B15; }
$t17 = namespace\__loadI32($l3);
$l3 = ($l9) ? $l3 : $t17;
$t18 = ($l8 & 0xFFFFFFFF);
if ($t18 === 0) { goto B60; } elseif ($t18 === 1) { goto B15; } elseif ($t18 === 2) { goto B15; } elseif ($t18 === 3) { goto B59; } else { goto B60; }
B60:
if ((((namespace\__loadI6416U($l3)) === 29300))) { goto B58; }
goto B15;
B59:
$t21 = namespace\__loadI6432U((($l3 + 1) & 0xFFFFFFFF));
$t22 = namespace\__loadI6432U($l3);
$l8 = ($t21 << (32 & 63)) | $t22;
if ((($l8 === 7233173975518767220))) { goto B58; }
if ((($l8 === 7308324465885208948))) { goto B58; }
if ((($l8 === 8747238844642845300))) { goto B58; }
if ((($l8 !== 8390047116561442420))) { goto B15; }
B58:
$l9 = ((((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l8 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 < 2))) { goto B15; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B27; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l0 + 440)) + $l9) & 0xFFFFFFFF)));
$l10 = $l3;
if ((!(($l10 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B26; }
$l3 = (namespace\__loadI3216U((((($l5 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF)));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B25; }
$l3 = ($l7 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l3 + 16));
$t35 = namespace\__loadI64($l3 + 8);
$l12 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l12) ? (((($l11 >> 56) & 255)) & 31) : $t35), -3);
if ((((5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B100; }
$t37 = namespace\__loadI32($l3);
$l3 = ($l12) ? $l3 : $t37;
$t38 = ($l11 & 0xFFFFFFFF);
if ($t38 === 0) { goto B112; } elseif ($t38 === 1) { goto B111; } elseif ($t38 === 2) { goto B114; } elseif ($t38 === 3) { goto B100; } elseif ($t38 === 4) { goto B100; } elseif ($t38 === 5) { goto B113; } else { goto B112; }
B114:
if (((namespace\f21($l3, 1059049, 5)))) { goto B100; }
$l1 = ($l10 << (32 & 63)) | 1;
goto B15;
B113:
if ((((namespace\__loadI64($l3)) === 7310575213499737460))) { goto B15; }
goto B100;
B112:
if ((((namespace\f21($l3, 1056994, 3)) === 0))) { goto B15; }
goto B100;
B111:
if ((((namespace\__loadI32($l3)) === 1752457581))) { goto B15; }
B100:
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
B29:
namespace\f48(1661093569, 19);
namespace\__trap();
B28:
namespace\f48(1661093569, 34);
namespace\__trap();
B27:
namespace\f48(1661093569, 78);
namespace\__trap();
B26:
namespace\f48(1661093569, 84);
namespace\__trap();
B25:
namespace\f48(1661093569, 90);
namespace\__trap();
B15:
return $l1;
}
}
