<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F144 {
public static function run($l0, $l1) {
$t0 = namespace\__loadF64($l1 + 2696);
$t1 = namespace\__loadI328U((($l1 + 2708) & 0xFFFFFFFF));
$l2 = (F942::run($t0, $t1));
$t3 = namespace\__loadF64($l1 + 2712);
$t4 = namespace\__loadI328U((($l1 + 2724) & 0xFFFFFFFF));
$l3 = (F942::run($t3, $t4));
$t6 = namespace\__loadF64($l1 + 2728);
$t7 = namespace\__loadI328U((($l1 + 2740) & 0xFFFFFFFF));
$l4 = (F942::run($t6, $t7));
$t9 = namespace\__loadF64($l1 + 2744);
$t10 = namespace\__loadI328U((($l1 + 2756) & 0xFFFFFFFF));
namespace\__storeF64($l0 + 24, (F942::run($t9, $t10)));
namespace\__storeF64($l0 + 16, $l4);
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeF64($l0, $l2);
}
}
