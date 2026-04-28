<?php
function antarabangsa() {
    ob_start(); // Start output buffering
    ?>

    <div class="div-section" id="pelajar_antarabangsa">
            <div class="sub-header"><h4>STATISTIK BILANGAN PELAJAR ANTARABANGSA DI DALAM NEGARA</h4></div>
            <div class="box-continent">
                <div class="continent-tab active" data-continent="a-eropah">EROPAH</div>
                <div class="continent-tab" data-continent="a-asia">ASIA</div>
                <div class="continent-tab" data-continent="a-amerika">AMERIKA</div>
                <div class="continent-tab" data-continent="a-afrika">AFRIKA</div>
            </div>

                <!-- EROPAH -->
                <div class="div-data-list active" id="a-eropah">
                    <table>
                        <tr>
                            <th>NO</th>
                            <th>NEGARA</th>
                            <th>JUMLAH SEMASA</th>
                        </tr>
                        <tr>
                            <td class="td-no">1</td>
                            <td class="td-country">United Kingdom</td>
                            <td class="td-total"><div class="numbers">308</div></td>
                        </tr>
                        <tr>
                            <td class="td-no">2</td>
                            <td class="td-country">Russia</td>
                             <td class="td-total"><div class="numbers">382</div></td>
                        </tr>
                        <tr>
                            <td class="td-no">3</td>
                            <td class="td-country">Hungary</td>
                             <td class="td-total"><div class="numbers">11</div></td>
                        </tr>
                    </table>
                </div>

                <!-- ASIA -->
                <div class="div-data-list" id="a-asia">
                    <table>
                        <tr><th>NO</th>
                            <th>NEGARA</th>
                            <th>JUMLAH SEMASA</th>
                        </tr>
                        <tr>
                            <td class="td-no">1</td>
                            <td class="td-country">Japan</td>
                             <td class="td-total"><div class="numbers">50</div></td>
                        </tr>
                        <tr>
                            <td class="td-no">2</td>
                            <td class="td-country">Korea</td>
                             <td class="td-total"><div class="numbers">40</div></td>
                        </tr>
                        <tr>
                            <td class="td-no">3</td>
                            <td class="td-country">China</td>
                             <td class="td-total"><div class="numbers">60</div></td>
                        </tr>
                    </table>
                </div>


                <!-- AMERIKA -->
                <div class="div-data-list" id="a-amerika">
                    <table>
                        <tr>
                            <th>NO</th>
                            <th>NEGARA</th>
                            <th>JUMLAH SEMASA</th>
                        </tr>
                        <tr>
                            <td class="td-no">1</td>
                            <td class="td-country">United States</td>
                             <td class="td-total"><div class="numbers">327</div></td>
                        </tr>
                    </table>
                </div>

                <!-- AFRIKA -->
                <div class="div-data-list" id="a-afrika">
                    <table>
                        <tr>
                            <th>NO</th>
                            <th>NEGARA</th>
                            <th>JUMLAH SEMASA</th>
                        </tr>
                        <tr>
                            <td class="td-no">1</td>
                            <td class="td-country">Egypt</td>
                             <td class="td-total"><div class="numbers">80</div></td>
                        </tr>
                        <tr>
                            <td class="td-no">2</td>
                            <td class="td-country">Afrika Selatan</td>
                             <td class="td-total"><div class="numbers">30</div></td>
                        </tr>
                    </table>
                </div>
        </div>

<?php
   return ob_get_clean(); // Return the buffered output
   }
?>