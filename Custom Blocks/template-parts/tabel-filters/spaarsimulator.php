<div class="bank-filter-group-inner">

	<h1 class="bank-filter-group-title"><?php the_title(); ?></h1>

	<div class="uk-grid uk-grid-small" data-uk-grid-margin>

		<div class="uk-width-medium-1-2">
			<h3 class="bank-filter-title"><?php _e( 'Bank', 'bankshopper' ); ?></h3>
			<select class="uk-width-1-1" data-filter-populate data-filter-select data-filter-key="bank">
				<option value=""><?php _e( 'Geen filter - Toon alle producten', 'bankshopper' ); ?></option>
			</select>
		</div>
		<div class="uk-width-medium-1-2">
			<h3 class="bank-filter-title"><?php _e( 'Jongerenrekening', 'bankshopper' ); ?></h3>
			<input type="checkbox" data-filter-click data-filter-key="jongeren" data-filter-value="1">
			<i class="uk-icon-question-circle bs_tooltip" data-content="<?php esc_attr_e( 'Een jongerenrekening is een rekening voor een persoon die niet ouder is dan de maximum leeftijd die voor de rekening geldt. (Bv: 21 jaar) Deze precieze leeftijdsvoorwaarden kunnen van rekening tot rekening verschillen en worden bij de bijkomende voorwaarden vermeld. Een jongere kan meestal ook een niet-jongerenrekening openen.', 'bankshopper' ); ?>"></i>
		</div>

		<div class="uk-width-medium-1-2">
			<h3 class="bank-filter-title"><?php _e( 'Duur van uw belegging', 'bankshopper' ); ?></h3>
			<input class="bank-range-slider uk-range uk-width-1-1" type="range" value="30" data-uk-range min="1" max="120" step="1" data-sibling=".bank-spaarsim-maanden">
		</div>
		<div class="uk-width-medium-1-2">
			<h3 class="bank-filter-title uk-hidden-small">&nbsp;</h3>
			<input class="bank-spaarsim-field -short bank-spaarsim-maanden uk-margin-small-right" type="number" value="30" min="1" max="120">
			<?php _e( 'maanden', 'bankshopper' ); ?>
		</div>

		<div class="uk-width-medium-1-2">
			<div class="uk-grid uk-grid-small">
				<div class="uk-width-medium-1-2">
					<h3 class="bank-filter-title"><?php _e( 'Startbedrag', 'bankshopper' ); ?></h3>
					<input type="number" class="bank-spaarsim-field bank-spaarsim-startbedrag -icon-euro uk-width-1-1" value="20000" min="0" max="500000"><br>
					<i class="uk-icon-question-circle bs_tooltip" data-content="<?php esc_attr_e( 'De simulatie gaat uit van een storting de eerste dag van de volgende maand. Het maximum startkapitaal dat u kan ingeven in de simulator is 500000 euro.', 'bankshopper' ); ?>"></i>
				</div>
				<div class="uk-width-medium-1-2">
					<h3 class="bank-filter-title"><?php _e( 'Periodiek sparen', 'bankshopper' ); ?></h3>
					<input type="number" class="bank-spaarsim-field bank-spaarsim-periodiek -icon-euro uk-width-1-1" value="0" min="0">
				</div>
			</div>
		</div>
		<div class="uk-width-medium-1-2">
			<div class="uk-grid uk-grid-small">
				<div class="uk-width-medium-1-2">
					<h3 class="bank-filter-title">&nbsp;</h3>
					<select class="bank-spaarsim-field bank-spaarsim-periode">
						<option value="1" selected="selected"><?php _e( 'Maandelijks', 'bankshopper' ); ?></option>
						<option value="2"><?php _e( 'Tweemaandelijks', 'bankshopper' ); ?></option>
						<option value="3"><?php _e( 'Driemaandelijks', 'bankshopper' ); ?></option>
						<option value="4"><?php _e( 'Viermaandelijks', 'bankshopper' ); ?></option>
						<option value="6"><?php _e( 'Zesmaandelijks', 'bankshopper' ); ?></option>
						<option value="12"><?php _e( 'Jaarlijks', 'bankshopper' ); ?></option>
					</select><br>
					<i class="uk-icon-question-circle bs_tooltip" data-content="<?php esc_attr_e( 'Periodiek bedrag, de eerste storting gaat in op de eerste dag van de volgende maand.', 'bankshopper' ); ?>"></i>
				</div>
			</div>
		</div>

	</div>

	<?php /*
	<button class="uk-button uk-button-primary uk-button-large uk-margin-top"><?php _e( 'De simulatie starten', 'bankshopper' ); ?></button>
	*/ ?>

</div>
