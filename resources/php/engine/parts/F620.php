<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F620 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l10 = ($__bloodpdfEngineG0 - 4272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = (namespace\__loadI328U($l1));
namespace\__storeI328($l1, 0);
if ((($l11 === 0))) { goto B27; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l10 + 4144) & 0xFFFFFFFF, $l1, 104);
$t2 = namespace\__loadI64($l0 + 1568);
$l12 = (namespace\__loadI32($l10 + 4228));
if (((($l12 ^ \PHP_INT_MIN) < ($t2 ^ \PHP_INT_MIN)))) { goto B32; }
namespace\f48(1007760662, 14);
namespace\__trap();
B32:
$l13 = (namespace\__loadF64($l0 + 3184));
$l14 = (namespace\__loadF64($l0 + 3176));
$l15 = (namespace\__loadI32($l0 + 3232));
$l11 = (namespace\__loadI32($l0 + 1560));
F671::run(($l10 + 4120) & 0xFFFFFFFF, $l0, $l1);
$l16 = ($l11 + ((($l12 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l10 + 4120)) === 1))) { goto B52; }
if (((($l3 & 255) === 0))) { goto B56; }
if (((namespace\__loadI328U((($l16 + 1368) & 0xFFFFFFFF))))) { goto B56; }
if ((((namespace\__loadI328U((($l16 + 1416) & 0xFFFFFFFF))) === 0))) { goto B56; }
$l11 = (namespace\__loadI32($l0 + 3224));
$l3 = (namespace\__loadI32($l0 + 3232));
$l17 = (($l11 < $l3)) ? $l11 : $l3;
$t18 = namespace\__loadI32($l0 + 2640);
$l1 = (((((($l11 * 920) & 0xFFFFFFFF)) + $t18) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
$l18 = (namespace\__loadI32($l0 + 2648));
$l14 = (namespace\__loadF64($l10 + 4152));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 <= $l3))) { goto B51; }
if ((($l11 >= $l18))) { goto B80; }
$l13 = (namespace\__loadF64((($l1 + 920) & 0xFFFFFFFF)));
if (((($l4 + $l14) < ($l13 + (-0.01))))) { goto B83; }
$l17 = $l11;
goto B51;
B83:
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t25 = namespace\__loadF64($l1);
$t26 = namespace\__loadF64((($l1 + 40) & 0xFFFFFFFF));
$l4 = $l4 + (($t25 + $t26) - $l13);
$l1 = ($l1 + 4294966376) & 0xFFFFFFFF;
continue 1;
B80:
break;
}
namespace\f48(1007760662, 68);
namespace\__trap();
B56:
$l4 = $l14 - $l13;
$l19 = (($l15 * 920) & 0xFFFFFFFF);
$l17 = ($l15 + 128) & 0xFFFFFFFF;
$l20 = ($l0 + 1616) & 0xFFFFFFFF;
$l21 = ($l0 + 2320) & 0xFFFFFFFF;
$l22 = $l15;
$l1 = 4294849536;
$l14 = (namespace\__loadF64($l10 + 4152));
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B51; }
$l23 = (namespace\__loadI64($l0 + 2648));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B115; }
$l18 = (namespace\__loadI32($l0 + 2640));
$l3 = ((($l18 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$t32 = namespace\__loadF64((($l3 + 118576) & 0xFFFFFFFF));
$t33 = namespace\__loadF64((($l3 + 118616) & 0xFFFFFFFF));
$l13 = $t32 + $t33;
if (((($l4 + $l14) < ($l13 + (-0.01))))) { goto B124; }
if (((($l15 ^ $l11) === 4294967295))) { goto B114; }
$l24 = ((($l15 + $l11) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l25 = $l24;
if (((($l25 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B135; }
$l23 = (namespace\__loadI64((($l3 + 118344) & 0xFFFFFFFF)));
namespace\__storeI64($l10 + 40, $l23);
namespace\__storeI64($l10 + 32, (namespace\__loadI64((($l3 + 118336) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 24, (namespace\__loadI64((($l3 + 118328) & 0xFFFFFFFF))));
if ((($l23 > 0))) { goto B148; }
if ((($l23 !== -5764607523034234880))) { goto B147; }
B148:
namespace\f73(($l10 + 24) & 0xFFFFFFFF);
$l18 = (namespace\__loadI32($l0 + 2640));
$l23 = (namespace\__loadI64($l10 + 40));
B147:
$t44 = namespace\__loadI328U($l0 + 3274);
$t45 = namespace\__loadF64($l18 + 864);
F607::run(($l10 + 3200) & 0xFFFFFFFF, $l21, $l20, $l24, ($l10 + 24) & 0xFFFFFFFF, $t44, $t45, 0);
if ((($l23 < 1))) { goto B163; }
namespace\f64(($l10 + 24) & 0xFFFFFFFF);
B163:
F608::run($l0, ($l10 + 3200) & 0xFFFFFFFF);
$t47 = namespace\__loadI64($l0 + 2648);
if ((!(($l25 ^ \PHP_INT_MIN) < ($t47 ^ \PHP_INT_MIN)))) { goto B113; }
$l18 = (namespace\__loadI32($l0 + 2640));
B135:
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t50 = namespace\__loadF64((((((($l18 + $l19) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + 119496) & 0xFFFFFFFF));
$l4 = ($l4 + $t50) - $l13;
$l1 = ($l1 + 920) & 0xFFFFFFFF;
continue 1;
B124:
break;
}
$l17 = ($l15 + $l11) & 0xFFFFFFFF;
goto B51;
B115:
namespace\f48(1007760662, 123);
namespace\__trap();
B114:
namespace\f45(1007760662, 149);
namespace\__trap();
B113:
namespace\f48(1007760662, 196);
namespace\__trap();
B52:
$l17 = (namespace\__loadI32($l10 + 4128));
$l4 = (namespace\__loadF64($l10 + 4136));
B51:
$t53 = namespace\__loadI64($l0 + 2648);
$l22 = $l17;
if ((!(($l22 ^ \PHP_INT_MIN) < ($t53 ^ \PHP_INT_MIN)))) { goto B209; }
$l13 = (namespace\__loadF64($l10 + 4152));
$l1 = ((namespace\__loadI32($l0 + 2640)) + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadF64($l1 + 816));
$l26 = (namespace\__loadF64($l1 + 856));
$l11 = 1;
if (((F169::run($l16)) & 1)) { goto B223; }
if (((namespace\__loadI328U($l16 + 3038)))) { goto B223; }
if ((((namespace\__loadF64($l16 + 2792)) < (0.999)))) { goto B223; }
if ((((namespace\__loadI64((($l16 + 1936) & 0xFFFFFFFF))) !== 0))) { goto B223; }
$l11 = 1;
if (((F605::run($l16)) & 1)) { goto B223; }
$l11 = (int)(((namespace\__loadI328U($l16 + 3044)) !== 0));
B223:
$l18 = (namespace\__loadI328U($l10 + 4246));
$l3 = (F639::run($l18));
if (($l11)) { goto B247; }
if (($l3 & 1)) { goto B247; }
if ((((namespace\__loadI328U($l16 + 3084)) === 2))) { goto B247; }
if ((((namespace\__loadI32($l0 + 3236)) > 255))) { goto B247; }
if ((((namespace\__loadI64($l10 + 4184)) !== 0))) { goto B258; }
if (($l18 & 255)) { goto B247; }
B258:
$l13 = ($l4 + $l13) - $l14;
if (((((int)(($l13 >= (-0.5)))) === 0))) { goto B247; }
$t82 = namespace\__loadF64($l10 + 4168);
if (((((int)((($l13 + $t82) > ($l26 + (0.02))))) === 0))) { goto B247; }
namespace\__storeI64($l10 + 3176, (namespace\__loadI64($l0 + 2688)));
namespace\__storeI64($l10 + 3184, (namespace\__loadI64($l0 + 2696)));
$l23 = (namespace\__loadI64($l0 + 2704));
namespace\__storeI64($l10 + 3192, $l23);
$l18 = (namespace\__loadI32($l0 + 3224));
if ((($l23 > 0))) { goto B281; }
if ((($l23 !== -5764607523034234880))) { goto B280; }
B281:
namespace\f73(($l10 + 3176) & 0xFFFFFFFF);
B280:
$l1 = ($l0 + 1304) & 0xFFFFFFFF;
$l3 = 2294967296;
$l11 = (namespace\__loadI32($l10 + 4236));
if ((($l11 === 4294967295))) { goto B291; }
$t92 = namespace\__loadI64($l0 + 2624);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t92 ^ \PHP_INT_MIN)))) { goto B291; }
$l3 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2616)) + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF)));
B291:
$l14 = (namespace\__loadF64($l0 + 3168));
$l15 = (namespace\__loadI328U($l0 + 3271));
$l26 = (namespace\__loadF64($l0 + 3184));
$l27 = (namespace\__loadF64($l0 + 3176));
$l19 = (namespace\__loadI32($l0 + 3232));
$l28 = (namespace\__loadF64($l0 + 3160));
$l29 = (namespace\__loadF64($l0 + 3152));
$l24 = (namespace\__loadI328U($l0 + 3269));
$l16 = (namespace\__loadI328U($l0 + 3270));
$l30 = (namespace\__loadF64($l0 + 3144));
F561::run(($l10 + 48) & 0xFFFFFFFF, $l1, $l12);
namespace\__storeI328($l10 + 3084, 1);
$l1 = (F140::run($l1, ($l10 + 48) & 0xFFFFFFFF));
namespace\__storeI32($l0 + 3224, $l17);
namespace\__storeI32($l10 + 4228, $l1);
$t107 = namespace\__loadI64($l0 + 2648);
if ((!(($l22 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN)))) { goto B208; }
$l1 = ((namespace\__loadI32($l0 + 2640)) + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l10, (namespace\__loadI64((($l1 + 568) & 0xFFFFFFFF))));
namespace\__storeI64($l10 + 8, (namespace\__loadI64((($l1 + 576) & 0xFFFFFFFF))));
$l23 = (namespace\__loadI64((($l1 + 584) & 0xFFFFFFFF)));
namespace\__storeI64($l10 + 16, $l23);
if ((($l23 > 0))) { goto B342; }
if ((($l23 !== -5764607523034234880))) { goto B341; }
B342:
namespace\f73($l10);
B341:
$l1 = ($l0 + 2688) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B351; }
namespace\f64($l1);
B351:
$l11 = ($l0 + 3152) & 0xFFFFFFFF;
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l10)));
$l4 = 0.0;
if ((($l13 < (0.0)))) { goto B365; }
$l4 = $l13;
if ((($l13 != (0.0)))) { goto B365; }
$l4 = 0.0;
B365:
namespace\__storeF64($l0 + 3144, $l4);
namespace\__storeI328($l0 + 3271, 0);
namespace\__storeI328($l0 + 3269, 1);
namespace\__storeI64($l11, 0);
namespace\__storeI64($l11 + 8, 0);
namespace\__storeI328($l0 + 3270, (int)(($l13 <= (0.5))));
$l11 = ((namespace\__loadI32($l0 + 3248)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B207; }
namespace\__storeI32($l0 + 3248, $l11);
$l11 = ((namespace\__loadI32($l0 + 3252)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B206; }
namespace\__storeI32($l0 + 3252, $l11);
$l11 = ((namespace\__loadI32($l0 + 3236)) + 1) & 0xFFFFFFFF;
if ((($l11 === 0))) { goto B205; }
namespace\__storeI32($l0 + 3236, $l11);
F475::run($l0, ($l10 + 4144) & 0xFFFFFFFF, $l2, $l5, $l6, $l7, $l8, $l9);
$l11 = (namespace\__loadI32($l0 + 3236));
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l17 > $l11))) { goto B204; }
namespace\__storeI32($l0 + 3236, $l17);
$l11 = (namespace\__loadI32($l0 + 3252));
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l17 > $l11))) { goto B203; }
namespace\__storeI32($l0 + 3252, $l17);
$l11 = (namespace\__loadI32($l0 + 3248));
$l17 = ($l11 + 4294967295) & 0xFFFFFFFF;
if ((($l17 > $l11))) { goto B202; }
namespace\__storeI32($l0 + 3248, $l17);
F782::run($l0, $l22, $l3, $l7, $l8, $l9);
namespace\__storeI32($l0 + 3224, $l18);
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B415; }
namespace\f64($l1);
B415:
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l10 + 3192)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l10 + 3184)));
namespace\__storeI64($l1, (namespace\__loadI64($l10 + 3176)));
namespace\__storeI328($l0 + 3270, $l16);
namespace\__storeF64($l0 + 3144, $l30);
namespace\__storeI328($l0 + 3269, $l24);
namespace\__storeI32($l0 + 3232, $l19);
namespace\__storeF64($l0 + 3160, $l28);
namespace\__storeF64($l0 + 3152, $l29);
namespace\__storeI328($l0 + 3271, $l15);
namespace\__storeF64($l0 + 3184, $l26);
namespace\__storeF64($l0 + 3176, $l27);
namespace\__storeF64($l0 + 3168, $l14);
goto B27;
B247:
$t139 = namespace\__loadF64((($l1 + 808) & 0xFFFFFFFF));
$l3 = ($l0 + 2616) & 0xFFFFFFFF;
F615::run(($l10 + 4144) & 0xFFFFFFFF, $l2 + $t139, $l4, ($l0 + 1896) & 0xFFFFFFFF, $l3);
F616::run($l0, ($l10 + 4144) & 0xFFFFFFFF, $l17);
$l1 = 2294967296;
$l11 = (namespace\__loadI32($l10 + 4236));
if ((($l11 === 4294967295))) { goto B444; }
$t142 = namespace\__loadI64($l0 + 2624);
if ((!(($l11 ^ \PHP_INT_MIN) < ($t142 ^ \PHP_INT_MIN)))) { goto B444; }
$l1 = (namespace\__loadI32((((((namespace\__loadI32($l3)) + ((($l11 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF)));
B444:
$l23 = (namespace\__loadI64($l0 + 2648));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B201; }
$l11 = (namespace\__loadI32($l0 + 2640));
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B462; }
namespace\__store24($l10 + 4248, 0, $l23, $l11);
F618::run(($l10 + 4248) & 0xFFFFFFFF, $l23, $l23, 2015521325);
$l11 = (namespace\__loadI32($l10 + 4248));
$l23 = (namespace\__loadI64($l10 + 4256));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l10 + 4264)), $l23, $l11);
B462:
namespace\f474(((($l11 + ((($l17 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l10 + 4144) & 0xFFFFFFFF);
F782::run($l0, $l22, $l1, $l7, $l8, $l9);
goto B27;
B209:
namespace\f48(1007760662, 221);
namespace\__trap();
B208:
namespace\f48(1007760662, 371);
namespace\__trap();
B207:
namespace\f45(1007760662, 408);
namespace\__trap();
B206:
namespace\f45(1007760662, 415);
namespace\__trap();
B205:
namespace\f45(1007760662, 422);
namespace\__trap();
B204:
namespace\f45(1007760662, 436);
namespace\__trap();
B203:
namespace\f45(1007760662, 443);
namespace\__trap();
B202:
namespace\f45(1007760662, 450);
namespace\__trap();
B201:
namespace\f48(1007760662, 544);
namespace\__trap();
B27:
$__bloodpdfEngineG0 = ($l10 + 4272) & 0xFFFFFFFF;
}
}
