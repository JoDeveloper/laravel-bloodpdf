<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F139 {
public static function run($l0, $l1) {
$t0 = namespace\__loadF64($l1 + 2720);
$t1 = namespace\__loadI328U((($l1 + 2732) & 0xFFFFFFFF));
$l2 = (F976::run($t0, $t1));
$t3 = namespace\__loadF64($l1 + 2736);
$t4 = namespace\__loadI328U((($l1 + 2748) & 0xFFFFFFFF));
$l3 = (F976::run($t3, $t4));
$t6 = namespace\__loadF64($l1 + 2752);
$t7 = namespace\__loadI328U((($l1 + 2764) & 0xFFFFFFFF));
$l4 = (F976::run($t6, $t7));
$t9 = namespace\__loadF64($l1 + 2768);
$t10 = namespace\__loadI328U((($l1 + 2780) & 0xFFFFFFFF));
namespace\__storeF64($l0 + 24, (F976::run($t9, $t10)));
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeF64($l0, $l2);
}
}
