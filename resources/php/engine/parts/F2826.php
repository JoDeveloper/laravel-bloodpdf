<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2826 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = namespace\__loadI64($l2);
$l5 = (F2720::run($l0, $l1, $t0));
namespace\__storeI64($l2, $l5);
$l6 = 11;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B13; }
$l7 = ($l0 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U($l7));
$t4 = ($l8 + 4294967252) & 0xFFFFFFFF;
if ($t4 === 0) { goto B29; } elseif ($t4 === 1) { goto B26; } else { goto B30; }
B30:
$t5 = ($l8 + 4294967205) & 0xFFFFFFFF;
if ($t5 === 0) { goto B38; } elseif ($t5 === 1) { goto B27; } elseif ($t5 === 2) { goto B37; } else { goto B39; }
B39:
$t6 = ($l8 + 4294967173) & 0xFFFFFFFF;
if ($t6 === 0) { goto B44; } elseif ($t6 === 1) { goto B27; } elseif ($t6 === 2) { goto B43; } else { goto B45; }
B45:
if ((($l8 === 34))) { goto B28; }
if ((($l8 !== 58))) { goto B27; }
namespace\__storeI64($l2, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)));
$l6 = 5;
goto B13;
B44:
namespace\__storeI64($l2, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)));
$l6 = 0;
goto B13;
B43:
namespace\__storeI64($l2, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)));
$l6 = 1;
goto B13;
B38:
namespace\__storeI64($l2, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)));
$l6 = 2;
goto B13;
B37:
namespace\__storeI64($l2, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)));
$l6 = 3;
goto B13;
B29:
namespace\__storeI64($l2, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)));
$l6 = 4;
goto B13;
B28:
if (((($l3 & 255) === 0))) { goto B18; }
F2745::run(($l4 + 40) & 0xFFFFFFFF, $l0, $l1, $l5);
$l1 = (namespace\__loadI64($l4 + 40));
if ((((1 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B17; }
$t12 = ($l1 & 0xFFFFFFFF);
if ($t12 === 0) { goto B16; } elseif ($t12 === 1) { goto B13; } else { goto B16; }
B27:
if (((((($l8 + 4294967248) & 0xFFFFFFFF) & 255) > 9))) { goto B25; }
B26:
F2779::run(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l5);
$l6 = 13;
$l5 = (namespace\__loadI64($l4 + 8));
if ((((1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B13; }
$t16 = ($l5 & 0xFFFFFFFF);
if ($t16 === 0) { goto B24; } elseif ($t16 === 1) { goto B23; } else { goto B24; }
B25:
$l6 = 13;
if ((($l8 === 102))) { goto B21; }
if ((($l8 === 110))) { goto B20; }
if ((($l8 !== 116))) { goto B13; }
if ((namespace\__ltu64(((\is_int($v64 = $l1 - $l5) ? $v64 : namespace\__sub64($l1, $l5))), 4))) { goto B22; }
if ((((namespace\__loadI32($l7)) !== 1702195828))) { goto B13; }
$l5 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
if (((((F2724::run($l0, $l1, $l5)) & 1) === 0))) { goto B13; }
namespace\__storeI64($l2, $l5);
$l6 = 8;
goto B13;
B24:
$l5 = (namespace\__loadI64($l4 + 16));
if (((((F2724::run($l0, $l1, $l5)) & 1) === 0))) { goto B13; }
namespace\__storeI64($l2, $l5);
$l6 = 7;
goto B13;
B23:
$l6 = ($l3 & 255) ? 11 : 13;
goto B13;
B22:
if (((($l3 & 255) === 0))) { goto B13; }
$l6 = ((F2827::run($l0, $l1, $l5, 1702195828)) & 1) ? 11 : 13;
goto B13;
B21:
if (((((F2828::run($l0, $l1, $l5)) & 1) === 0))) { goto B19; }
$l9 = (\is_int($v64 = $l5 + 5) ? $v64 : namespace\__add64($l5, 5));
if (((((F2724::run($l0, $l1, $l9)) & 1) === 0))) { goto B19; }
namespace\__storeI64($l2, $l9);
$l6 = 9;
goto B13;
B20:
if ((namespace\__ltu64(((\is_int($v64 = $l1 - $l5) ? $v64 : namespace\__sub64($l1, $l5))), 4))) { goto B148; }
if ((((namespace\__loadI32($l7)) !== 1819047278))) { goto B13; }
$l5 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
if (((((F2724::run($l0, $l1, $l5)) & 1) === 0))) { goto B13; }
namespace\__storeI64($l2, $l5);
$l6 = 10;
goto B13;
B148:
if (((($l3 & 255) === 0))) { goto B13; }
$l6 = ((F2827::run($l0, $l1, $l5, 1819047278)) & 1) ? 11 : 13;
goto B13;
B19:
if (((($l3 & 255) === 0))) { goto B13; }
if ((!namespace\__ltu64(((\is_int($v64 = $l1 - $l5) ? $v64 : namespace\__sub64($l1, $l5))), 5))) { goto B13; }
$l6 = ((F2827::run($l0, $l1, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1)), 1702063201)) & 1) ? 11 : 13;
goto B13;
B18:
$l9 = (F2738::run($l0, $l1, (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1))));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B177; }
if ((((namespace\__loadI328U((($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 34))) { goto B177; }
$l1 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
goto B176;
B177:
F2744::run(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, $l9, 0, ($l4 + 63) & 0xFFFFFFFF);
$t48 = namespace\__loadI64($l4 + 32);
$l1 = (((namespace\__loadI64($l4 + 24)) === 0)) ? $t48 : $l5;
B176:
$l6 = 13;
if ((($l1 === $l5))) { goto B13; }
namespace\__storeI64($l2, $l1);
$l6 = 6;
goto B13;
B17:
$l6 = 13;
goto B13;
B16:
namespace\__storeI64($l2, (namespace\__loadI64($l4 + 48)));
$l6 = 6;
B13:
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l6;
}
}
