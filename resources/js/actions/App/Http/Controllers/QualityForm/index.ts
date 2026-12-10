import QualityFormController from './QualityFormController'
import QualityPointController from './QualityPointController'
import QualityMeasurementController from './QualityMeasurementController'
import SpcController from './SpcController'
import TerminalController from './TerminalController'
const QualityForm = {
    QualityFormController: Object.assign(QualityFormController, QualityFormController),
QualityPointController: Object.assign(QualityPointController, QualityPointController),
QualityMeasurementController: Object.assign(QualityMeasurementController, QualityMeasurementController),
SpcController: Object.assign(SpcController, SpcController),
TerminalController: Object.assign(TerminalController, TerminalController),
}

export default QualityForm